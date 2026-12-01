<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public const STATUSES = ['pending_payment', 'paid', 'shipped', 'completed', 'cancelled'];

    public function index(Request $request): View
    {
        $request->validate([
            'status' => ['nullable', 'in:' . implode(',', self::STATUSES)],
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $base = Order::query()
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));

        $orders = (clone $base)
            ->status($request->status)
            ->with(['buyer:id,nama', 'product.seller:id,nama'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $ringkasan = [
            'jumlah_order' => (clone $base)->count(),
            'omzet'        => (clone $base)->where('status_pembayaran', 'paid')->sum('total_harga'),
            'per_status'   => collect(self::STATUSES)
                ->mapWithKeys(fn ($s) => [$s => (clone $base)->status($s)->count()]),
        ];

        return view('admin.transactions.index', [
            'orders'    => $orders,
            'ringkasan' => $ringkasan,
            'statuses'  => self::STATUSES,
        ]);
    }
}