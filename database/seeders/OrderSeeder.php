<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // إذا كان في طلبيات موجودة أصلاً، ما منكرّرهم
        if (Order::count() > 0) {
            return;
        }

        $borrowers = User::where('role', 'borrower')->get();
        $books = Book::where('quantity', '>', 0)->get();

        if ($borrowers->isEmpty() || $books->count() < 5) {
            return;
        }

        $ordersData = [
            [
                'borrower_index'     => 0,
                'status'             => 'received',
                'payment_method'     => 'cash_on_delivery',
                'payment_status'     => 'paid',
                'transaction_number' => null,
                'delivery_location'  => 'Damascus - Mazzeh',
                'notes'              => 'Please call before delivery',
                'days_ago'           => 20,
                'items'              => [
                    ['book_index' => 0, 'quantity' => 1, 'return_in_days' => -5],
                    ['book_index' => 1, 'quantity' => 1, 'return_in_days' => -3],
                ],
            ],
            [
                'borrower_index'     => 1,
                'status'             => 'received',
                'payment_method'     => 'shamcash',
                'payment_status'     => 'paid',
                'transaction_number' => 'SH-100201',
                'delivery_location'  => 'Damascus - Malki',
                'notes'              => null,
                'days_ago'           => 15,
                'items'              => [
                    ['book_index' => 2, 'quantity' => 2, 'return_in_days' => -1],
                ],
            ],
            [
                'borrower_index'     => 2,
                'status'             => 'shipped',
                'payment_method'     => 'shamcash',
                'payment_status'     => 'paid',
                'transaction_number' => 'SH-100202',
                'delivery_location'  => 'Damascus - Abu Rummaneh',
                'notes'              => 'Leave with building concierge',
                'days_ago'           => 10,
                'items'              => [
                    ['book_index' => 3, 'quantity' => 1, 'return_in_days' => 2],
                    ['book_index' => 4, 'quantity' => 1, 'return_in_days' => 5],
                ],
            ],
            [
                'borrower_index'     => 0,
                'status'             => 'shipped',
                'payment_method'     => 'cash_on_delivery',
                'payment_status'     => 'unpaid',
                'transaction_number' => null,
                'delivery_location'  => 'Damascus - Mazzeh',
                'notes'              => null,
                'days_ago'           => 6,
                'items'              => [
                    ['book_index' => 5, 'quantity' => 1, 'return_in_days' => 4],
                ],
            ],
            [
                'borrower_index'     => 3,
                'status'             => 'received',
                'payment_method'     => 'shamcash',
                'payment_status'     => 'paid',
                'transaction_number' => 'SH-100203',
                'delivery_location'  => 'Damascus - Kafr Souseh',
                'notes'              => 'Evening delivery preferred',
                'days_ago'           => 5,
                'items'              => [
                    ['book_index' => 0, 'quantity' => 1, 'return_in_days' => 7],
                    ['book_index' => 6, 'quantity' => 1, 'return_in_days' => 7],
                ],
            ],
            [
                'borrower_index'     => 4,
                'status'             => 'preparing',
                'payment_method'     => 'cash_on_delivery',
                'payment_status'     => 'unpaid',
                'transaction_number' => null,
                'delivery_location'  => 'Damascus - Shaalan',
                'notes'              => 'Call 15 minutes before arrival',
                'days_ago'           => 2,
                'items'              => [
                    ['book_index' => 7, 'quantity' => 1, 'return_in_days' => 10],
                ],
            ],
            [
                'borrower_index'     => 1,
                'status'             => 'preparing',
                'payment_method'     => 'shamcash',
                'payment_status'     => 'unpaid',
                'transaction_number' => 'SH-100204',
                'delivery_location'  => 'Damascus - Malki',
                'notes'              => null,
                'days_ago'           => 1,
                'items'              => [
                    ['book_index' => 8, 'quantity' => 2, 'return_in_days' => 12],
                    ['book_index' => 2, 'quantity' => 1, 'return_in_days' => 12],
                ],
            ],
            [
                'borrower_index'     => 5,
                'status'             => 'preparing',
                'payment_method'     => 'cash_on_delivery',
                'payment_status'     => 'unpaid',
                'transaction_number' => null,
                'delivery_location'  => 'Damascus - Midan',
                'notes'              => 'Urgent order',
                'days_ago'           => 0,
                'items'              => [
                    ['book_index' => 0, 'quantity' => 1, 'return_in_days' => 14],
                ],
            ],
        ];

        foreach ($ordersData as $data) {
            $borrower = $borrowers[$data['borrower_index'] % $borrowers->count()];
            $createdAt = now()->subDays($data['days_ago']);

            $totalPrice = 0;
            foreach ($data['items'] as $itemData) {
                $book = $books[$itemData['book_index'] % $books->count()];
                $totalPrice = $totalPrice + ($book->price * $itemData['quantity']);
            }

            $order = Order::create([
                'user_id'            => $borrower->id,
                'status'             => $data['status'],
                'payment_status'     => $data['payment_status'],
                'payment_method'     => $data['payment_method'],
                'transaction_number' => $data['transaction_number'],
                'delivery_location'  => $data['delivery_location'],
                'notes'              => $data['notes'],
                'total_price'        => $totalPrice,
            ]);

            // ضبط تاريخ الإنشاء ليكون موزّعاً على الأيام الماضية (لتجربة التقارير)
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();

            foreach ($data['items'] as $itemData) {
                $book = $books[$itemData['book_index'] % $books->count()];

                $order->items()->create([
                    'book_id'     => $book->id,
                    'quantity'    => $itemData['quantity'],
                    'unit_price'  => $book->price,
                    'return_date' => now()->addDays($itemData['return_in_days'])->toDateString(),
                ]);
            }
        }
    }
}