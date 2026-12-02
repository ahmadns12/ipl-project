<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Landing page: kategori teratas + produk terbaru. */
    public function __invoke(): View
    {
        $categories = Category::withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('nama_kategori')
            ->take(6)
            ->get();

        $latestProducts = Product::query()
            ->with('seller:id,nama')
            ->withAvg('reviews', 'rating')   // → reviews_avg_rating
            ->withCount('reviews')           // → reviews_count
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'latestProducts'));
    }
}
