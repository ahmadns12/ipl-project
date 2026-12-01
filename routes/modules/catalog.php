<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('catalog.show');
```

`routes/modules/seller-product.php`

```php
<?php

use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\SalesReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);
    Route::get('laporan-penjualan', SalesReportController::class)->name('report');
});