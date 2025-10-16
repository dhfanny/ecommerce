<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

// Produk publik
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Group API dengan accessKey middleware
Route::middleware('check.access.key')->group(function () {

    // Auth
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Produk 
    Route::post('/products', [ProductController::class, 'store']);

    // Orders
    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::get('/orders', [OrderController::class, 'history']);

    // Payment
    Route::post('/payment/{id}/pay', [PaymentController::class, 'pay']);
});

// Callback publik payment
Route::post('/payment/callback', [PaymentController::class, 'callback']);
