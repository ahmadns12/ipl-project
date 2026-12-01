<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\ShippingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private ShippingService $shipping,
        private OrderService $orders,
    ) {}

    /** Tombol "Beli Sekarang" di halaman detail produk. */
    public function buyNow(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_product' => ['required', 'integer', 'exists:products,id'],
            'jumlah'     => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $product = Product::findOrFail($data['id_product']);

        if ($product->id_seller === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat membeli produk milik toko sendiri.');
        }
        if ($data['jumlah'] > $product->stok) {
            return back()->with('error', "Stok tidak mencukupi. Tersedia {$product->stok} unit.");
        }

        $request->session()->put('buy_now', ['id_product' => $product->id, 'jumlah' => $data['jumlah']]);

        return redirect()->route('checkout.show', ['mode' => 'buy-now']);
    }

    public function show(Request $request): View|RedirectResponse
    {
        [$items, $mode] = $this->resolveItems($request);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada item untuk di-checkout.');
        }

        return view('checkout.show', [
            'items'    => $items,
            'mode'     => $mode,
            'subtotal' => $items->sum(fn ($i) => $i['product']->harga * $i['jumlah']),
            'couriers' => $this->shipping->couriers(),
            'user'     => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mode'              => ['required', 'in:cart,buy-now'],
            'kurir'             => ['required', 'in:' . implode(',', array_keys($this->shipping->couriers()))],
            'alamat_pengiriman' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        [$items, $mode] = $this->resolveItems($request, $data['mode']);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada item untuk di-checkout.');
        }

        try {
            $invoice = $this->orders->createOrders(
                $request->user(), $items, $data['kurir'], $data['alamat_pengiriman'], fromCart: $mode === 'cart'
            );
        } catch (InsufficientStockException $e) {
            // Alur alternatif 3a: stok habis → pesanan dibatalkan
            return redirect()->route('cart.index')->with('error', $e->getMessage() . ' Pesanan dibatalkan.');
        } catch (ModelNotFoundException) {
            return redirect()->route('cart.index')->with('error', 'Salah satu produk sudah tidak tersedia.');
        }

        $request->session()->forget('buy_now');

        return redirect()->route('payment.show', $invoice)->with('success', 'Pesanan dibuat. Silakan selesaikan pembayaran.');
    }

    /**
     * @return array{0: Collection<int, array{product: Product, jumlah: int}>, 1: string}
     */
    private function resolveItems(Request $request, ?string $mode = null): array
    {
        $mode ??= $request->query('mode', 'cart');

        if ($mode === 'buy-now') {
            $buyNow  = $request->session()->get('buy_now');
            $product = $buyNow ? Product::find($buyNow['id_product']) : null;

            return [
                $product ? collect([['product' => $product, 'jumlah' => $buyNow['jumlah']]]) : collect(),
                'buy-now',
            ];
        }

        $items = $request->user()->cartItems()->with('product')->get()
            ->filter(fn ($c) => $c->product && ! $c->product->trashed())
            ->map(fn ($c) => ['product' => $c->product, 'jumlah' => $c->jumlah])
            ->values();

        return [$items, 'cart'];
    }
}