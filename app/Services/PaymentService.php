<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function generateVa(): string
    {
        do {
            $va = config('shopease.va_prefix')
                . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (Order::where('va_number', $va)->exists());

        return $va;
    }

    public function sign(string $invoice, string $va, string $status): string
    {
        return hash_hmac('sha256', "{$invoice}|{$va}|{$status}", config('shopease.webhook_secret'));
    }

    /**
     * Titik masuk tunggal untuk callback pembayaran (dipakai webhook asli maupun tombol simulasi).
     * @return string paid | already_paid | cancelled | expired | stock_failed | not_found | invalid_signature | ignored
     */
    public function handleWebhook(array $payload): string
    {
        $invoice = (string) ($payload['invoice_number'] ?? '');
        $va      = (string) ($payload['va_number'] ?? '');
        $status  = (string) ($payload['status'] ?? '');
        $sig     = (string) ($payload['signature'] ?? '');

        if (! hash_equals($this->sign($invoice, $va, $status), $sig)) {
            return 'invalid_signature';
        }

        $first = Order::where('invoice_number', $invoice)->where('va_number', $va)->first();
        if (! $first) {
            return 'not_found';
        }

        return $status === 'success' ? $this->markPaid($invoice) : 'ignored';
    }

    /** Idempoten: dipanggil dua kali tidak memotong stok dua kali. */
    public function markPaid(string $invoice): string
    {
        try {
            return DB::transaction(function () use ($invoice) {
                $orders = Order::where('invoice_number', $invoice)->lockForUpdate()->get();

                if ($orders->isEmpty()) return 'not_found';
                if ($orders->every(fn ($o) => $o->status_pembayaran === PaymentStatus::Paid)) return 'already_paid';
                if ($orders->contains(fn ($o) => $o->status_pembayaran === PaymentStatus::Cancelled)) return 'cancelled';
                if ($orders->first()->batas_bayar->isPast()) return 'expired';

                foreach ($orders as $order) {
                    $product = Product::withTrashed()->findOrFail($order->id_product);

                    // Potong stok atomik (UPDATE ... WHERE stok >= jumlah)
                    if (! $product->kurangiStok($order->jumlah)) {
                        throw new InsufficientStockException($product->nama_produk);
                    }

                    $order->update([
                        'status_pembayaran' => PaymentStatus::Paid,
                        'paid_at'           => now(),
                    ]);
                }

                return 'paid';
            });
        } catch (InsufficientStockException) {
            // Transaksi di-rollback; batalkan invoice karena stok habis saat dibayar
            $this->cancelInvoice($invoice);

            return 'stock_failed';
        }
    }

    public function cancelInvoice(string $invoice): void
    {
        Order::where('invoice_number', $invoice)
            ->where('status_pembayaran', 'pending')
            ->update([
                'status_pembayaran' => 'cancelled',
                'status_pengiriman' => 'cancelled',
                'updated_at'        => now(),
            ]);
    }
}