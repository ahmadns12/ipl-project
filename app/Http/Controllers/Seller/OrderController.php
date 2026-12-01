<?php

namespace App\Http\Controllers\Seller;

use App\Enums\ShippingStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', 'in:paid,shipped,completed']]);

        $sellerId = $request->user()->id;
        $status   = $request->query('status', 'paid');   // default: pesanan masuk yang perlu dikirim

        $orders = Order::forSeller($sellerId)
            ->status($status)
            ->with(['buyer:id,nama', 'product'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('seller.orders.index', [
            'orders'     => $orders,
            'status'     => $status,
            'jumlahBaru' => Order::forSeller($sellerId)->status('paid')->count(),   // badge "pesanan baru"
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('actAsSeller', $order);

        $order->load(['buyer:id,nama,nomor_telepon', 'product']);

        return view('seller.orders.show', compact('order'));
    }

    public function ship(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('actAsSeller', $order);

        $data = $request->validate(
            ['nomor_resi' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9\-]+$/']],
            [
                'nomor_resi.required' => 'Nomor resi wajib diisi sebelum pesanan dikirim.',
                'nomor_resi.regex'    => 'Nomor resi hanya boleh berisi huruf, angka, dan tanda hubung.',
            ]
        );

        $berhasil = DB::transaction(function () use ($order, $data) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            // Hanya order Paid yang belum dikirim
            if ($locked->status !== 'paid') {
                return false;
            }

            $locked->update([
                'nomor_resi'        => strtoupper($data['nomor_resi']),
                'status_pengiriman' => ShippingStatus::Shipped,
                'shipped_at'        => now(),
            ]);

            return true;
        });

        if (! $berhasil) {
            return back()->with('error', 'Pesanan ini tidak dalam status siap kirim.');
        }

        return redirect()->route('seller.orders.index')->with('success', 'Pesanan berstatus Dikirim. Pembeli akan melihat nomor resi.');
    }
}