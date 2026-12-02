<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Landing page (menggantikan redirect '/' → katalog yang sebelumnya ada di routes/web.php)
Route::get('/', HomeController::class)->name('home');
