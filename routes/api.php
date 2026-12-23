<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ForgotPasswordController;



Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/forgot-password', [ForgotPasswordController::class, 'forgotPassword']);
    Route::post('auth/verify-reset-code', [ForgotPasswordController::class, 'verifyResetCode']);
    Route::post('auth/reset-password', [ForgotPasswordController::class, 'resetPassword']);
    Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    Route::middleware('auth:sanctum')->group(function () {
        // باقي الروابط المحمية (Profile, Orders, إلخ) بتنحط هون
         Route::prefix('orders')->group(function () {
            Route::post('/', [OrderController::class, 'store']);
             Route::get('/', [OrderController::class, 'index']);
              Route::get('/{id}', [OrderController::class, 'show']);

              Route::middleware('owner')->group(function () {
        Route::patch('/{id}/status', [OrderController::class, 'updateStatus']);
        Route::patch('/{id}/payment-status', [OrderController::class, 'updatePaymentStatus']);
    });
        });
    });
});