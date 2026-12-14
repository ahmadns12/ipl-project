<?php

use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\SalesReportController;
use App\Http\Controllers\Seller\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);
    Route::get('laporan-penjualan', SalesReportController::class)->name('report');
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
});