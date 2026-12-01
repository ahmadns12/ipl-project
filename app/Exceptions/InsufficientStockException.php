<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(public readonly string $namaProduk)
    {
        parent::__construct("Stok produk \"{$namaProduk}\" tidak mencukupi.");
    }
}