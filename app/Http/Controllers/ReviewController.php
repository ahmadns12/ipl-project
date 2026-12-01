<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('actAsBuyer', $order);

        if ($order->status !== 'completed') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah pesanan selesai.');
        }

        if ($order->review()->exists()) {
            return back()->with('error', 'Anda sudah memberi ulasan untuk pesanan ini.');
        }

        $data = $request->validate([
            'rating'   => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'rating.between'  => 'Rating harus bernilai 1 sampai 5.',
        ]);

        Review::create([
            'id_order'  => $order->id,
            'id_buyer'  => $request->user()->id,
            'rating'    => $data['rating'],
            'komentar'  => $data['komentar'] ?? null,
        ]);   // UNIQUE(id_order) di database menjadi pengaman terakhir

        return redirect()->route('orders.show', $order)->with('success', 'Ulasan berhasil dikirim.');
    }
}