<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:200'],
            'id_kategori' => ['required', 'exists:categories,id'],
            'harga'       => ['required', 'numeric', 'min:100', 'max:999999999'],
            'stok'        => ['required', 'integer', 'min:0', 'max:100000'],
            'deskripsi'   => ['nullable', 'string', 'max:5000'],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(Request $request): View
    {
        $products = $request->user()->products()
            ->with('category:id,nama_kategori')
            ->search($request->q)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('seller.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('seller.products.create', ['categories' => Category::orderBy('nama_kategori')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $data['id_seller'] = $request->user()->id;
        $data['foto'] = $request->hasFile('foto')
            ? $request->file('foto')->store('products', 'public')
            : null;

        Product::create($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('seller.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $data = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);   // hapus foto lama
            }
            $data['foto'] = $request->file('foto')->store('products', 'public');
        } else {
            unset($data['foto']);                                    // pertahankan foto lama
        }

        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        // Soft delete: foto dipertahankan karena order lama masih mereferensikan produk ini
        Cart::where('id_product', $product->id)->delete();           // keluarkan dari semua keranjang
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk dihapus.');
    }
}