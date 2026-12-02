<?php

use Illuminate\Support\Facades\Route;

// Setiap anggota punya file route sendiri di routes/modules/, tidak saling menyentuh web.php.
// Route '/' (landing) ada di routes/modules/home.php.
foreach (glob(__DIR__ . '/modules/*.php') as $file) {
    require $file;
}
