@extends('layouts.app')

@section('title', $product->nama_produk . ' — ShopEase')
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $product->deskripsi), 150) ?: 'Detail produk di ShopEase.')

@section('content')
@php
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';

    $user  = auth()->user();
    $stok  = (int) $product->stok;
    $avg   = $product->reviews_avg_rating;                 // null bila belum ada ulasan
    $count = (int) ($product->reviews_count ?? 0);
    $catSlug = $product->category?->getAttribute('slug');  // slug hanya ada bila controller memuatnya
@endphp

{{-- Breadcrumb --}}
<nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-2">
        <li><a href="{{ route('catalog.index') }}" class="hover:text-brand-700 hover:underline">Katalog</a></li>
        @if ($product->category)
            <li aria-hidden="true">›</li>
            <li>
                @if ($catSlug)
                    <a href="{{ route('catalog.index', ['kategori' => $catSlug]) }}" class="hover:text-brand-700 hover:underline">{{ $product->category->nama_kategori }}</a>
                @else
                    {{ $product->category->nama_kategori }}
                @endif
            </li>
        @endif
        <li aria-hidden="true">›</li>
        <li class="max-w-[16rem] truncate font-medium text-gray-700" aria-current="page">{{ $product->nama_produk }}</li>
    </ol>
</nav>

<div class="grid gap-8 lg:grid-cols-2 lg:gap-12">
    {{-- Foto --}}
    <div>
        <img src="{{ $product->foto_url }}" alt="{{ $product->nama_produk }}"
             class="aspect-square w-full rounded-xl border border-gray-200 bg-gray-100 object-cover">
    </div>

    {{-- Info --}}
    <div>
        @if ($product->category)
            <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">{{ $product->category->nama_kategori }}</span>
        @endif

        <h1 class="mt-3 text-2xl font-bold text-gray-900 md:text-3xl">{{ $product->nama_produk }}</h1>

        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1">
            <x-rating :value="$avg" size="md" />
            <a href="#ulasan" class="text-sm text-gray-600 hover:text-brand-700 hover:underline">{{ $count }} ulasan</a>
        </div>

        <p class="mt-4 text-3xl font-extrabold text-brand-700"><x-rupiah :value="$product->harga" /></p>

        <dl class="mt-4 space-y-1 text-sm">
            <div class="flex gap-2">
                <dt class="w-20 text-gray-500">Penjual</dt>
                <dd class="font-medium text-gray-900">{{ $product->seller?->nama ?? '—' }}</dd>
            </div>
            <div class="flex gap-2">
                <dt class="w-20 text-gray-500">Stok</dt>
                <dd>
                    @if ($stok < 1)
                        <span class="font-semibold text-red-600">Stok habis</span>
                    @elseif ($stok <= 5)
                        <span class="font-semibold text-amber-700">Tinggal {{ $stok }} unit</span>
                    @else
                        <span class="font-medium text-gray-900">{{ $stok }} unit tersedia</span>
                    @endif
                </dd>
            </div>
        </dl>

        <div class="mt-6">
            <h2 class="text-sm font-semibold text-gray-900">Deskripsi</h2>
            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-gray-600">{{ $product->deskripsi ?: 'Penjual belum menambahkan deskripsi untuk produk ini.' }}</p>
        </div>

        {{-- Panel beli --}}
        @guest
            <x-card class="mt-6">
                <p class="text-sm text-gray-600">Masuk ke akun Pembeli untuk menambahkan produk ke keranjang atau membeli langsung.</p>
                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-button size="lg" :href="$r('login')">Masuk untuk membeli</x-button>
                    <a href="{{ $r('register') }}" class="text-sm font-medium text-brand-700 hover:underline">Belum punya akun? Daftar</a>
                </div>
            </x-card>
        @endguest

        @auth
            @if ($user->isBuyer())
                <x-card class="mt-6">
                    <form method="POST" action="{{ $r('cart.store') }}"
                          x-data="{ qty: 1, max: {{ max($stok, 1) }} }" class="space-y-4">
                        @csrf
                        <input type="hidden" name="id_product" value="{{ $product->id }}">

                        <div>
                            <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <div class="mt-1 inline-flex items-center overflow-hidden rounded-lg border border-gray-300">
                                <button type="button" class="px-3 py-2 text-gray-600 hover:bg-gray-100 disabled:opacity-40"
                                        @click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1 || {{ $stok < 1 ? 'true' : 'false' }}" aria-label="Kurangi jumlah">
                                    <x-icon name="minus" class="h-4 w-4" />
                                </button>
                                <input id="jumlah" type="number" name="jumlah" min="1" max="{{ max($stok, 1) }}"
                                       x-model.number="qty" @change="qty = Math.min(max, Math.max(1, parseInt(qty) || 1))"
                                       @disabled($stok < 1)
                                       class="w-16 border-x border-gray-300 py-2 text-center text-sm focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                <button type="button" class="px-3 py-2 text-gray-600 hover:bg-gray-100 disabled:opacity-40"
                                        @click="qty = Math.min(max, qty + 1)" :disabled="qty >= max || {{ $stok < 1 ? 'true' : 'false' }}" aria-label="Tambah jumlah">
                                    <x-icon name="plus" class="h-4 w-4" />
                                </button>
                            </div>
                            @error('jumlah') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <x-button type="submit" size="lg" variant="secondary" class="sm:flex-1" :disabled="$stok < 1">
                                <x-icon name="shopping-cart" class="h-5 w-5" />
                                Tambah ke Keranjang
                            </x-button>
                            <x-button type="submit" size="lg" variant="primary" class="sm:flex-1"
                                      :formaction="$r('checkout.buy-now')" :disabled="$stok < 1">
                                Beli Sekarang
                            </x-button>
                        </div>

                        @if ($stok < 1)
                            <p class="text-sm font-medium text-red-600">Stok habis — produk belum bisa dibeli.</p>
                        @endif
                    </form>
                </x-card>
            @endif
        @endauth
    </div>
</div>

{{-- Ulasan --}}
<section id="ulasan" class="mt-12 scroll-mt-24 border-t border-gray-200 pt-10">
    <h2 class="text-xl font-bold text-gray-900 md:text-2xl">Ulasan Pembeli</h2>

    @if ($count > 0 && ! is_null($avg))
        <div class="mt-4 flex items-center gap-4">
            <p class="text-4xl font-extrabold text-gray-900">{{ number_format((float) $avg, 1) }}</p>
            <div>
                <x-rating :value="$avg" size="lg" />
                <p class="mt-0.5 text-sm text-gray-600">dari {{ $count }} ulasan</p>
            </div>
        </div>
    @endif

    @if ($reviews->isNotEmpty())
        <ul class="mt-6 divide-y divide-gray-200 rounded-xl border border-gray-200 bg-white shadow-sm">
            @foreach ($reviews as $review)
                <li class="flex gap-4 p-5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold uppercase text-brand-700" aria-hidden="true">
                        {{ \Illuminate\Support\Str::substr($review->buyer?->nama ?? '?', 0, 1) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                            <p class="text-sm font-semibold text-gray-900">{{ $review->buyer?->nama ?? 'Pembeli' }}</p>
                            <p class="text-xs text-gray-500">{{ $review->created_at?->translatedFormat('d F Y') }}</p>
                        </div>
                        <x-rating :value="$review->rating" size="sm" class="mt-1" />
                        @if (filled($review->komentar))
                            <p class="mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-gray-700">{{ $review->komentar }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $reviews->fragment('ulasan')->links() }}
        </div>
    @else
        <x-empty-state class="mt-6" icon="star" title="Belum ada ulasan"
                       text="Ulasan muncul setelah pembeli menyelesaikan pesanan produk ini." />
    @endif
</section>
@endsection
