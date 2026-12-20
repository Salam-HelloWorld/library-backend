<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Book;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use ApiResponse;

    public function store(StoreOrderRequest $request)
    {
        // جلب البيانات التي نجحت في التحقق فقط
        $validated = $request->validated();

        // المرحلة 1: فحص توفر الكمية لكل كتاب قبل إنشاء الطلب (بدون خصم الآن)
        foreach ($validated['items'] as $item) {
            $book = Book::find($item['book_id']);

            // إذا بعت الفرونت كمية نأخذها، وإذا لم يبعث نعتبرها 1
            if (isset($item['quantity'])) {
                $quantity = $item['quantity'];
            } else {
                $quantity = 1;
            }

            // إذا كانت الكمية المتوفرة في المكتبة أقل من المطلوبة نرفض الطلب
            if ($book->quantity < $quantity) {
                return $this->error(
                    'BOOK_NOT_AVAILABLE',
                    'The requested quantity for book (' . $book->title . ') is not available.',
                    409
                );
            }
        }

        // تجهيز الملاحظات: إذا موجودة نأخذها، وإلا نضعها null
        if (isset($validated['notes'])) {
            $notes = $validated['notes'];
        } else {
            $notes = null;
        }

        // المرحلة 2: حفظ الطلب الأساسي والكتب التابعة له داخل Transaction
        $order = DB::transaction(function () use ($request, $validated, $notes) {

            // إنشاء سطر جديد في جدول orders
            $order = Order::create([
                'user_id'           => $request->user()->id,
                'status'            => 'preparing',
                'payment_status'    => 'unpaid',
                'payment_method'    => $validated['payment_method'],
                'delivery_location' => $validated['delivery_location'],
                'notes'             => $notes,
            ]);

            // إضافة كل كتاب مطلوب كسطر جديد في جدول order_items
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

        // المرحلة 3: تحميل علاقة الكتب لعرضها في الـ Resource ثم إرجاع الرد
        $order->load('items.book');

        return $this->success(new OrderResource($order), 201);
    }
}
