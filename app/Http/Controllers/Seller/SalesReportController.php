<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);

        $rekap = Order::query()
            ->join('products', 'products.id', '=', 'orders.id_product')
            ->where('products.id_seller', $request->user()->id)
            ->where('orders.status_pembayaran', 'paid')
            ->when($request->from, fn ($q, $d) => $q->whereDate('orders.paid_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('orders.paid_at', '<=', $d))
            ->selectRaw('products.id, products.nama_produk,
                         SUM(orders.jumlah) AS terjual,
                         SUM(orders.harga_satuan * orders.jumlah) AS omzet')
            ->groupBy('products.id', 'products.nama_produk')
            ->orderByDesc('omzet')
            ->get();

        return view('seller.report', [
            'rekap'        => $rekap,
            'totalTerjual' => $rekap->sum('terjual'),
            'totalOmzet'   => $rekap->sum('omzet'),
        ]);
    }
}