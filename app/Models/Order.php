<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Filter berdasarkan status gabungan (State Diagram SDD 3.6)
    public function scopeStatus(Builder $q, ?string $status): Builder
    {
        return match ($status) {
            'pending_payment' => $q->where('status_pembayaran', 'pending'),
            'paid'            => $q->where('status_pembayaran', 'paid')->where('status_pengiriman', 'waiting'),
            'shipped'         => $q->where('status_pembayaran', 'paid')->where('status_pengiriman', 'shipped'),
            'completed'       => $q->where('status_pengiriman', 'completed'),
            'cancelled'       => $q->where('status_pembayaran', 'cancelled'),
            default           => $q,
        };
    }

    // Order milik toko seller tertentu (termasuk produk yang sudah di-soft-delete)
    public function scopeForSeller(Builder $q, int $sellerId): Builder
    {
        return $q->whereIn('id_product', Product::withTrashed()->where('id_seller', $sellerId)->select('id'));
    }
}
