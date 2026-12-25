<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Http\Resources\OrderResource;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Traits\ApiResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function index()
    {
        // 1. بطاقات الملخص الأساسية
        $totalBorrowers = User::where('role', 'borrower')->count();
        $totalCategories = Category::count();
        $totalBooks = Book::count();
        $availableBooks = Book::where('quantity', '>', 0)->count();
        $outOfStockBooks = Book::where('quantity', 0)->count();
        $lowStockBooksCount = Book::whereBetween('quantity', [1, 3])->count();
        $totalOrders = Order::count();
        $paidRevenue = (float) Order::where('payment_status', 'paid')->sum('total_price');

        // 2. توزيع الطلبيات حسب الحالة
        $ordersBreakdown = [
            'preparing' => Order::where('status', 'preparing')->count(),
            'shipped'   => Order::where('status', 'shipped')->count(),
            'received'  => Order::where('status', 'received')->count(),
        ];

        // 3. توزيع الطلبيات حسب الدفع
        $paymentsBreakdown = [
            'paid'   => Order::where('payment_status', 'paid')->count(),
            'unpaid' => Order::where('payment_status', 'unpaid')->count(),
        ];

        // 4. أحدث 5 طلبيات
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // 5. تنبيهات المخزون (الكتب التي نفدت أو قاربت على النفاد: من 0 إلى 3)
        $lowStockBooks = Book::with('category')
            ->where('quantity', '<=', 3)
            ->orderBy('quantity', 'asc')
            ->take(10)
            ->get();

        return $this->success([
            'summary' => [
                'total_borrowers'       => $totalBorrowers,
                'total_categories'      => $totalCategories,
                'total_books'           => $totalBooks,
                'available_books'       => $availableBooks,
                'out_of_stock_books'    => $outOfStockBooks,
                'low_stock_books_count' => $lowStockBooksCount,
                'total_orders'          => $totalOrders,
                'paid_revenue'          => $paidRevenue,
            ],
            'orders_breakdown'   => $ordersBreakdown,
            'payments_breakdown' => $paymentsBreakdown,
            'recent_orders'      => OrderResource::collection($recentOrders),
            'low_stock_books'    => BookResource::collection($lowStockBooks),
        ], 200);
    }
}