<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()->cartItems()->with('product.seller:id,nama')->get();

        return view('cart.index', [
            'items'    => $items,
            'subtotal' => $items->sum(fn ($i) => $i->subtotal),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_product' => ['required', 'integer', 'exists:products,id'],
            'jumlah'     => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $product = Product::findOrFail($data['id_product']);

        if ($product->id_seller === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat membeli produk milik toko sendiri.');
        }

        $cart = Cart::firstOrNew(['id_buyer' => $request->user()->id, 'id_product' => $product->id]);
        $jumlahBaru = ($cart->exists ? $cart->jumlah : 0) + $data['jumlah'];

        if ($jumlahBaru > $product->stok) {
            return back()->with('error', "Stok tidak mencukupi. Tersedia {$product->stok} unit.");
        }

        $cart->jumlah = $jumlahBaru;
        $cart->save();

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->id_buyer === $request->user()->id, 403);

        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1', 'max:1000']]);

        if ($data['jumlah'] > $cart->product->stok) {
            return back()->with('error', "Stok tidak mencukupi. Tersedia {$cart->product->stok} unit.");
        }

        $cart->update(['jumlah' => $data['jumlah']]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->id_buyer === $request->user()->id, 403);

        $cart->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}