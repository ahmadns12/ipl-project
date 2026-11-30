<?php

// Pemilik modul: C (Cart, Checkout & Pembayaran VA)

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:buyer'])
    ->prefix('cart')
    ->name('cart.')
    ->group(function (): void {
        Route::post('/', [CartController::class, 'store'])->name('store');
    });