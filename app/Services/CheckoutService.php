<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use DomainException;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CheckoutService
{
    public function __construct(
        private readonly ShippingService $shippingService,
    ) {}

    /**
     * Proses checkout item keranjang buyer menjadi satu invoice pesanan (pending payment).
     *
     * Aturan:
     * - Ongkir dibebankan 1x per invoice_number (item pertama = tarif penuh, item berikutnya = 0).
     * - Saat checkout hanya memvalidasi ketersediaan stok & status produk (belum memotong stok;
     *   pemotongan stok atomik dilakukan saat status pembayaran berubah menjadi Paid).
     *
     * @param  array<int, int|string>|null  $cartIds
     * @return EloquentCollection<int, Order>
     */
    public function checkout(
        User $buyer,
        string $courierCode,
        string $alamatPengiriman,
        ?array $cartIds = null,
    ): EloquentCollection {
        $alamatPengiriman = trim($alamatPengiriman);
        if ($alamatPengiriman === '') {
            throw new InvalidArgumentException('Alamat pengiriman wajib diisi.');
        }

        $courier = $this->shippingService->getCourier($courierCode);
        $ongkir = $courier['tarif'];

        return DB::transaction(function () use ($buyer, $courier, $ongkir, $alamatPengiriman, $cartIds): EloquentCollection {
            $cartQuery = $buyer->cartItems()
                ->orderBy('id')
                ->lockForUpdate();

            if ($cartIds !== null && $cartIds !== []) {
                $cartQuery->whereIn('id', $cartIds);
            }

            $cartItems = $cartQuery->get();

            if ($cartItems->isEmpty()) {
                throw new DomainException('Keranjang belanja kosong atau item yang dipilih tidak ditemukan.');
            }

            $products = Product::withTrashed()
                ->whereIn('id', $cartItems->pluck('id_product')->unique())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cartItems as $item) {
                $product = $products->get($item->id_product);

                if (! $product || $product->trashed()) {
                    $productName = $product?->nama_produk ?? ('ID #' . $item->id_product);
                    throw new DomainException("Produk \"{$productName}\" sudah tidak tersedia.");
                }

                if ($item->jumlah <= 0 || ! $product->hasAvailableStock((int) $item->jumlah)) {
                    throw new DomainException(
                        "Stok produk \"{$product->nama_produk}\" tidak mencukupi (tersedia: {$product->stok})."
                    );
                }
            }

            $invoiceNumber = $this->generateUniqueInvoiceNumber();
            $vaNumber = $this->generateUniqueVaNumber();
            $batasBayar = now()->addHours((int) config('shopease.order_expire_hours', 24));

            $createdOrders = new EloquentCollection();

            foreach ($cartItems->values() as $index => $item) {
                /** @var Product $product */
                $product = $products->get($item->id_product);
                $itemOngkir = $index === 0 ? $ongkir : 0.0;
                $hargaSatuan = (float) $product->harga;
                $totalHarga = round(($hargaSatuan * (int) $item->jumlah) + $itemOngkir, 2);

                $order = Order::create([
                    'id_buyer'          => $buyer->id,
                    'id_product'        => $product->id,
                    'invoice_number'    => $invoiceNumber,
                    'jumlah'            => (int) $item->jumlah,
                    'harga_satuan'      => $hargaSatuan,
                    'ongkir'            => $itemOngkir,
                    'total_harga'       => $totalHarga,
                    'kurir'             => $courier['code'],
                    'alamat_pengiriman' => $alamatPengiriman,
                    'status_pembayaran' => PaymentStatus::Pending,
                    'status_pengiriman' => ShippingStatus::Waiting,
                    'va_number'         => $vaNumber,
                    'batas_bayar'       => $batasBayar,
                ]);

                $order->setRelation('product', $product);
                $createdOrders->push($order);
            }

            Cart::whereIn('id', $cartItems->pluck('id'))->delete();

            return $createdOrders;
        });
    }

    private function generateUniqueInvoiceNumber(): string
    {
        do {
            $invoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('invoice_number', $invoice)->exists());

        return $invoice;
    }

    private function generateUniqueVaNumber(): string
    {
        $prefix = (string) config('shopease.va_prefix', '8808');

        do {
            $suffix = now()->format('ymd') . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $vaNumber = substr($prefix . $suffix, 0, 30);
        } while (Order::where('va_number', $vaNumber)->exists());

        return $vaNumber;
    }
}
