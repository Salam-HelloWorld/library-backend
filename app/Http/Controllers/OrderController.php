<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Book;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\UpdatePaymentStatusRequest;


class OrderController extends Controller
{
    use ApiResponse;

    public function store(StoreOrderRequest $request)
    {
      
        $validated = $request->validated();
        $totalPrice = 0;

        foreach ($validated['items'] as $item) {
            $book = Book::find($item['book_id']);

            // اذا نبعتت ناخدها والا حطيتا 1
            if (isset($item['quantity'])) {
                $quantity = $item['quantity'];
            } else {
                $quantity = 1;
            }

            if ($book->quantity < $quantity) {
                return $this->error(
                    'BOOK_NOT_AVAILABLE',
                    'The requested quantity for book (' . $book->title . ') is not available.',
                    409
                );
            }
            $totalPrice = $totalPrice + ($book->price * $quantity);
        }

       
        if (isset($validated['notes'])) {
            $notes = $validated['notes'];
        } else {
            $notes = null;
        }

        
       $order = DB::transaction(function () use ($request, $validated, $notes, $totalPrice) {
            
            
            $order = Order::create([
                'user_id'           => $request->user()->id,
                'status'            => 'preparing',
                'payment_status'    => 'unpaid',
                'payment_method'    => $validated['payment_method'],
                'transaction_number' => $validated['payment_method'] === 'shamcash' ? $validated['transaction_number'] : null,
                'delivery_location' => $validated['delivery_location'],
                'notes'             => $notes,
                'total_price'       => $totalPrice,
            ]);

            // ضيف كل كتاب مطلوب كسطر جديد بجدول order_items
            foreach ($validated['items'] as $item) {
                $book = Book::find($item['book_id']);

                if (isset($item['quantity'])) {
                    $quantity = $item['quantity'];
                } else {
                    $quantity = 1;
                }

                $order->items()->create([
                    'book_id'     => $book->id,
                    'quantity'    => $quantity,
                    'unit_price'  => $book->price,
                    'return_date' => $item['return_date'],
                ]);
            }

            return $order;
        });

        
        $order->load('items.book');

        return $this->success(new OrderResource($order), 201);
    }



        
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'owner') {
           
            $orders = Order::with(['user', 'items.book'])
                ->latest()
                ->get();
        } else {
           
            $orders = $user->orders()
                ->with('items.book')
                ->latest()
                ->get();
        }

        return $this->success(OrderResource::collection($orders), 200);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();

     
        $order = Order::find($id);

        
        if (!$order) {
            return $this->error('NOT_FOUND', 'Order not found.', 404);
        }

    
        if ($user->role !== 'owner' && $order->user_id != $user->id) {
            return $this->error('FORBIDDEN', 'You are not allowed to view this order.', 403);
        }

       
        if ($user->role === 'owner') {
            $order->load(['user', 'items.book']);
        } else {
            $order->load('items.book');
        }

        return $this->success(new OrderResource($order), 200);
    }

    
    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
       
        $order = Order::with('items')->find($id);

        
        if (!$order) {
            return $this->error('NOT_FOUND', 'Order not found.', 404);
        }

        
        $newStatus = $request->validated()['status'];
        $isValidTransition =
            ($order->status === 'preparing' && $newStatus === 'shipped') ||
            ($order->status === 'shipped' && $newStatus === 'received');

        if (!$isValidTransition) {
            return $this->error('INVALID_STATUS_TRANSITION', 'Invalid order status transition.', 409);
        }

        if ($newStatus === 'shipped') {
            
            DB::beginTransaction();

            try {
                
                foreach ($order->items as $item) {
                    
                    $book = Book::lockForUpdate()->find($item->book_id);

                   
                    if (!$book || $book->quantity < $item->quantity) {
                        DB::rollBack();
                        return $this->error('BOOK_NOT_AVAILABLE', 'Not enough stock for one of the books.', 409);
                    }

                    
                    $book->quantity = $book->quantity - $item->quantity;
                    $book->save();
                }

              
                $order->update(['status' => 'shipped']);

                DB::commit();
            } catch (\Throwable $e) {
                
                DB::rollBack();
                throw $e;
            }
        } else {
            
            $order->update(['status' => $newStatus]);
        }

       
        $order->load(['user', 'items.book']);

        return $this->success(new OrderResource($order), 200);
    }

    
    public function updatePaymentStatus(UpdatePaymentStatusRequest $request, $id)
    {
        
        $order = Order::find($id);

        if (!$order) {
            return $this->error('NOT_FOUND', 'Order not found.', 404);
        }

        
        $order->update([
            'payment_status' => $request->validated()['payment_status'],
        ]);

       
        $order->load(['user', 'items.book']);

        return $this->success(new OrderResource($order), 200);
    }


    

}
