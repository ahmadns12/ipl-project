<?php

namespace App\Services;

use InvalidArgumentException;

class ShippingService
{
    /**
     * Ambil daftar kurir beserta nama dan tarifnya dari config/shopease.php.
     *
     * @return array<string, array{nama: string, tarif: int|float}>
     */
    public function getAvailableCouriers(): array
    {
        return config('shopease.couriers', []);
    }

    /**
     * Periksa apakah kode kurir terdaftar pada konfigurasi.
     */
    public function isValidCourier(string $courierCode): bool
    {
        return array_key_exists($courierCode, $this->getAvailableCouriers());
    }

    /**
     * Ambil detail kurir berdasarkan kode.
     *
     * @return array{code: string, nama: string, tarif: float}
     */
    public function getCourier(string $courierCode): array
    {
        $couriers = $this->getAvailableCouriers();

        if (! array_key_exists($courierCode, $couriers)) {
            throw new InvalidArgumentException("Kurir \"{$courierCode}\" tidak tersedia.");
        }

        return [
            'code'  => $courierCode,
            'nama'  => (string) $couriers[$courierCode]['nama'],
            'tarif' => (float) $couriers[$courierCode]['tarif'],
        ];
    }

    /**
     * Hitung tarif ongkos kirim tetap untuk kode kurir terpilih.
     */
    public function calculateCost(string $courierCode): float
    {
        return $this->getCourier($courierCode)['tarif'];
    }
}
