<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private ShippingService $shipping,
        private PaymentService $payment,
    ) {}

    /**
     * Buat order dari daftar item. Satu order per item, satu invoice + satu VA untuk semuanya.
     * Ongkir dibebankan SEKALI per seller (pada item pertama seller tersebut).
     *
     * @param  Collection<int, array{product: Product, jumlah: int}>  $items
     * @return string nomor invoice
     * @throws InsufficientStockException
     */
    public function createOrders(User $buyer, Collection $items, string $kurir, string $alamat, bool $fromCart): string
    {
        $tarif = $this->shipping->tarif($kurir);

        return DB::transaction(function () use ($buyer, $items, $kurir, $alamat, $fromCart, $tarif) {
            $invoice = $this->generateInvoice();
            $va      = $this->payment->generateVa();
            $batas   = now()->addHours(config('shopease.order_expire_hours'));
            $sellerSudahOngkir = [];

            foreach ($items as $item) {
                // Kunci baris produk selama pengecekan stok
                $product = Product::whereKey($item['product']->id)->lockForUpdate()->firstOrFail();
                $jumlah  = $item['jumlah'];

                if ($product->stok < $jumlah) {
                    throw new InsufficientStockException($product->nama_produk);
                }

                $ongkir = isset($sellerSudahOngkir[$product->id_seller]) ? 0 : $tarif;
                $sellerSudahOngkir[$product->id_seller] = true;

                Order::create([
                    'id_buyer'          => $buyer->id,
                    'id_product'        => $product->id,
                    'invoice_number'    => $invoice,
                    'jumlah'            => $jumlah,
                    'harga_satuan'      => $product->harga,
                    'ongkir'            => $ongkir,
                    'total_harga'       => $product->harga * $jumlah + $ongkir,
                    'kurir'             => $kurir,
                    'alamat_pengiriman' => $alamat,
                    'status_pembayaran' => 'pending',
                    'status_pengiriman' => 'waiting',
                    'va_number'         => $va,
                    'batas_bayar'       => $batas,
                ]);

                if ($fromCart) {
                    Cart::where('id_buyer', $buyer->id)->where('id_product', $product->id)->delete();
                }
            }

            return $invoice;
        });
    }

    private function generateInvoice(): string
    {
        do {
            $code = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('invoice_number', $code)->exists());

        return $code;
    }
}