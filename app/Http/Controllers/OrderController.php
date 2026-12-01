<?php

namespace App\Http\Controllers;

use App\Enums\ShippingStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', 'in:pending_payment,paid,shipped,completed,cancelled']]);

        $orders = Order::where('id_buyer', $request->user()->id)
            ->status($request->status)
            ->with(['product.seller:id,nama', 'review:id,id_order'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('actAsBuyer', $order);

        $order->load(['product.seller:id,nama', 'review']);

        return view('orders.show', [
            'order'    => $order,
            'timeline' => $this->timeline($order),
        ]);
    }

    /** Tombol "Pesanan Diterima": Shipped → Completed, lalu dana diteruskan ke saldo Seller (SDD 3.4.2). */
    public function confirm(Order $order): RedirectResponse
    {
        Gate::authorize('actAsBuyer', $order);

        $berhasil = DB::transaction(function () use ($order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($locked->status !== 'shipped') {
                return false;
            }

            $locked->update([
                'status_pengiriman' => ShippingStatus::Completed,
                'completed_at'      => now(),
            ]);

            // Dana penjualan (tanpa ongkir) diteruskan ke saldo seller
            User::whereKey($locked->product->id_seller)
                ->increment('saldo', $locked->harga_satuan * $locked->jumlah);

            return true;
        });

        if (! $berhasil) {
            return back()->with('error', 'Pesanan hanya dapat dikonfirmasi setelah berstatus Dikirim.');
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Terima kasih! Silakan beri ulasan untuk produk ini.');
    }

    /** Riwayat status yang ditampilkan ke Buyer (FR-SHP-02). */
    private function timeline(Order $order): array
    {
        $steps = [
            ['label' => 'Pesanan dibuat',       'at' => $order->created_at,  'done' => true],
            ['label' => 'Pembayaran diterima',  'at' => $order->paid_at,     'done' => (bool) $order->paid_at],
            ['label' => 'Dikirim' . ($order->nomor_resi ? " (Resi: {$order->nomor_resi})" : ''),
                                                'at' => $order->shipped_at,  'done' => (bool) $order->shipped_at],
            ['label' => 'Pesanan selesai',      'at' => $order->completed_at, 'done' => (bool) $order->completed_at],
        ];

        if ($order->status === 'cancelled') {
            // Pesanan batal tidak punya langkah pembayaran/pengiriman
            $steps = [
                $steps[0],
                ['label' => 'Pesanan dibatalkan', 'at' => $order->updated_at, 'done' => true],
            ];
        }

        return $steps;
    }
}