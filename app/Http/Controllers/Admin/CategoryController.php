<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('nama_kategori')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:categories,nama_kategori'],
        ]);

        Category::create([
            'nama_kategori' => $data['nama_kategori'],
            'slug'          => Str::slug($data['nama_kategori']),
        ]);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100',
                Rule::unique('categories', 'nama_kategori')->ignore($category->id)],
        ]);

        $category->update([
            'nama_kategori' => $data['nama_kategori'],
            'slug'          => Str::slug($data['nama_kategori']),
        ]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // FK restrict: tolak jika masih ada produk (termasuk yang di-soft-delete)
        if ($category->products()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh produk, tidak dapat dihapus.');
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}