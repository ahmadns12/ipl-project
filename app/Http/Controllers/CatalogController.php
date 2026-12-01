<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:120'],
            'sort'     => ['nullable', 'in:terbaru,termurah,termahal'],
        ]);

        $products = Product::query()
            ->with(['seller:id,nama', 'category:id,nama_kategori'])
            ->withAvg('reviews', 'rating')          // → reviews_avg_rating
            ->withCount('reviews')                  // → reviews_count
            ->search($request->q)
            ->inCategory($request->kategori)
            ->when($request->sort === 'termurah', fn ($q) => $q->orderBy('harga'))
            ->when($request->sort === 'termahal', fn ($q) => $q->orderByDesc('harga'))
            ->when(! in_array($request->sort, ['termurah', 'termahal'], true), fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'products'   => $products,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load(['seller:id,nama', 'category:id,nama_kategori'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        // 'reviews.created_at' dikualifikasi karena relasi hasManyThrough juga join ke tabel orders
        $reviews = $product->reviews()
            ->with('buyer:id,nama')
            ->latest('reviews.created_at')
            ->paginate(5);

        return view('catalog.show', compact('product', 'reviews'));
    }
}