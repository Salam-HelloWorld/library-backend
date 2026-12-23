<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // راوتات محمية بـ Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        // البروفايل
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::post('/profile', [ProfileController::class, 'update']); // لرفع صورة البروفايل عبر multipart/form-data

        // التصفح والبحث وعرض كتاب
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{categoryId}/books', [BookController::class, 'availableByCategory']);
        Route::get('/search', [BookController::class, 'search']);
        Route::get('/books/{id}', [BookController::class, 'show']);

        // راوتات صاحب المكتبة (Owner)
        Route::middleware('owner')->group(function () {
            // الكتب
            Route::get('/books', [BookController::class, 'index']);
            Route::post('/books', [BookController::class, 'store']);
            Route::put('/books/{id}', [BookController::class, 'update']);
            Route::post('/books/{id}', [BookController::class, 'update']); // اختياري لرفع صورة غلاف عبر multipart/form-data

            // التصنيفات
            Route::post('/categories', [CategoryController::class, 'store']);
            Route::put('/categories/{id}', [CategoryController::class, 'update']);
            Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
        });
    });
});