<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'id_buyer', 'id_product', 'invoice_number', 'jumlah',
        'harga_satuan', 'ongkir', 'total_harga', 'kurir',
        'alamat_pengiriman', 'status_pembayaran', 'status_pengiriman',
        'nomor_resi', 'va_number', 'batas_bayar',
        'paid_at', 'shipped_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'            => 'integer',
            'harga_satuan'      => 'decimal:2',
            'ongkir'            => 'decimal:2',
            'total_harga'       => 'decimal:2',
            'status_pembayaran' => PaymentStatus::class,
            'status_pengiriman' => ShippingStatus::class,
            'batas_bayar'       => 'datetime',
            'paid_at'           => 'datetime',
            'shipped_at'        => 'datetime',
            'completed_at'      => 'datetime',
        ];
    }

    // --- Relasi ---
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_buyer');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_product')->withTrashed();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'id_order');
    }

    // Status gabungan (sesuai scopeStatus dan State Diagram SDD 3.6)
    public function getStatusAttribute(): string
    {
        if ($this->status_pembayaran === PaymentStatus::Cancelled) {
            return 'cancelled';
        }
        if ($this->status_pembayaran === PaymentStatus::Pending) {
            return 'pending_payment';
        }
        if ($this->status_pengiriman === ShippingStatus::Completed) {
            return 'completed';
        }
        if ($this->status_pengiriman === ShippingStatus::Shipped) {
            return 'shipped';
        }

        return 'paid';
    }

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
