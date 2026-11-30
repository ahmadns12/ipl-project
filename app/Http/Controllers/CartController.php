<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $buyerId = (int) $request->user()->id;

        $items = Cart::query()
            ->with('product')
            ->where('id_buyer', $buyerId)
            ->orderBy('id')
            ->get();

        $totalBelanja = $items->sum(function (Cart $item): float {
            if (! $item->product || $item->product->trashed()) {
                return 0.0;
            }

            return (float) $item->product->harga * (int) $item->jumlah;
        });

        return view('cart.index', [
            'items'        => $items,
            'totalBelanja' => $totalBelanja,
        ]);
    }

    public function store(StoreCartRequest $request): RedirectResponse
    {
        $buyerId = (int) $request->user()->id;
        $productId = (int) $request->validated('id_product');
        $jumlahTambah = (int) $request->validated('jumlah');

        try {
            DB::transaction(function () use ($buyerId, $productId, $jumlahTambah): void {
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

    public function update(UpdateCartRequest $request, Cart $cart): RedirectResponse
    {
        if ((int) $cart->id_buyer !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses ke item keranjang ini.');
        }

        $jumlahBaru = (int) $request->validated('jumlah');

        try {
            DB::transaction(function () use ($cart, $jumlahBaru): void {
                $lockedCart = Cart::query()
                    ->whereKey($cart->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedCart) {
                    throw new \RuntimeException('Item keranjang tidak ditemukan.');
                }

                $product = Product::query()
                    ->whereKey($lockedCart->id_product)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw new \RuntimeException('Produk tidak tersedia atau sudah dihapus.');
                }

                if ($jumlahBaru > (int) $product->stok) {
                    throw new \RuntimeException(
                        "Jumlah melebihi stok tersedia (sisa stok: {$product->stok})."
                    );
                }

                $lockedCart->update([
                    'jumlah' => $jumlahBaru,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        if ((int) $cart->id_buyer !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses ke item keranjang ini.');
        }

        $cart->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk dihapus dari keranjang.');
    }
}