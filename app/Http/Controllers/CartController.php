<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartRequest;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function store(StoreCartRequest $request): RedirectResponse
    {
        $buyerId = (int) $request->user()->id;
        $productId = (int) $request->validated('id_product');
        $jumlahTambah = (int) $request->validated('jumlah');

        try {
            DB::transaction(function () use ($buyerId, $productId, $jumlahTambah): void {
                // Pastikan produk ada, belum di-soft-delete, dan kunci barisnya
                $product = Product::query()
                    ->whereKey($productId)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw new \RuntimeException('Produk tidak tersedia atau sudah dihapus.');
                }

                if ((int) $product->stok < 1) {
                    throw new \RuntimeException('Stok produk sedang habis.');
                }

                $cartItem = Cart::query()
                    ->where('id_buyer', $buyerId)
                    ->where('id_product', $product->id)
                    ->lockForUpdate()
                    ->first();

                $totalJumlah = ($cartItem?->jumlah ?? 0) + $jumlahTambah;

                if ($totalJumlah > (int) $product->stok) {
                    throw new \RuntimeException(
                        "Jumlah melebihi stok tersedia (sisa stok: {$product->stok})."
                    );
                }

                if ($cartItem) {
                    $cartItem->update([
                        'jumlah' => $totalJumlah,
                    ]);
                } else {
                    Cart::query()->create([
                        'id_buyer'   => $buyerId,
                        'id_product' => $product->id,
                        'jumlah'     => $jumlahTambah,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }
}