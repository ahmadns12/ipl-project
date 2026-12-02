<?php

namespace App\Services;

use InvalidArgumentException;

class ShippingService
{
    public function couriers(): array
    {
        return config('shopease.couriers');
    }

    public function tarif(string $kurir): int
    {
        $couriers = $this->couriers();

        if (! isset($couriers[$kurir])) {
            throw new InvalidArgumentException('Kurir tidak dikenal.');
        }

        return (int) $couriers[$kurir]['tarif'];
    }
}