<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/beli-sekarang', [CheckoutController::class, 'buyNow'])->name('checkout.buy-now');

    Route::get('/pembayaran/{invoice}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{invoice}/simulasi', [PaymentController::class, 'simulate'])->name('payment.simulate');
    Route::post('/pembayaran/{invoice}/batal', [PaymentController::class, 'cancel'])->name('payment.cancel');
});

// Invoice digital: buyer pemilik, seller terkait, atau admin (dicek di controller)
Route::middleware('auth')->get('/invoice/{invoice}', [PaymentController::class, 'invoice'])->name('invoice.show');

// Callback Payment Gateway (tanpa login, tanpa CSRF; diamankan signature)
Route::post('/webhook/payment', [PaymentController::class, 'webhook'])->name('webhook.payment');