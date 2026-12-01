<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
});
```

`routes/modules/checkout.php`

```php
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