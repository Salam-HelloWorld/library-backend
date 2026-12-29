<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;

Route::prefix('v1')->group(function () {
    Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*');

    // 1. المصادقة العامة 
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [ForgotPasswordController::class, 'forgotPassword']);
        Route::post('/verify-reset-code', [ForgotPasswordController::class, 'verifyResetCode']);
        Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);
    });

    // 2. التصفح والبحث العام 
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{categoryId}/books', [BookController::class, 'availableByCategory']);
    Route::get('/search', [BookController::class, 'search']);
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);

    // 3. المسارات المحمية بـ Sanctum (تحتاج تسجيل دخول)
    Route::middleware('auth:sanctum')->group(function () {

        // تسجيل الخروج
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // البروفايل (Profile)
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::post('/profile', [ProfileController::class, 'update']);

        // المفضلة (تحتاج حساب ليُحفظ للمستخدم)
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites/{book}/toggle', [FavoriteController::class, 'toggle']);

        // الطلبيات / الاستعارة (Orders)
        Route::prefix('orders')->group(function () {
            Route::post('/', [OrderController::class, 'store']);
            Route::get('/', [OrderController::class, 'index']);
            Route::get('/{id}', [OrderController::class, 'show']);

            // إجراءات صاحب المكتبة على الطلبيات
            Route::middleware('owner')->group(function () {
                Route::patch('/{id}/status', [OrderController::class, 'updateStatus']);
                Route::patch('/{id}/payment-status', [OrderController::class, 'updatePaymentStatus']);
            });
        });

        // إدارة الكتب والتصنيفات (صاحب المكتبة Owner فقط)
        Route::middleware('owner')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index']);

            Route::post('/books', [BookController::class, 'store']);
            Route::put('/books/{id}', [BookController::class, 'update']);
            Route::post('/books/{id}', [BookController::class, 'update']);

            Route::post('/categories', [CategoryController::class, 'store']);
            Route::put('/categories/{id}', [CategoryController::class, 'update']);
            Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
        });
    });
});