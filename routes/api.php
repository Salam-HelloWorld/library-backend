<?php

use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile', [ProfileController::class, 'update']); // اختياري ومفيد لرفع الصور (multipart/form-data)
    Route::post('/book',[BookController::class,'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::get('/categories/{categoryId}/books', [BookController::class, 'availableByCategory']);
    Route::get('/search', [BookController::class, 'search']);
    Route::get('/books/{id}', [BookController::class, 'show']);


});

Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    Route::middleware('auth:sanctum')->group(function () {
        // باقي الروابط المحمية (Profile, Orders, إلخ) بتنحط هون
    });
});

