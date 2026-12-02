@extends('layouts.app')

@section('title', 'ShopEase — Belanja dan Berjualan Jadi Mudah')
@section('full-width', '1')

@section('content')
@php
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';
    $role = auth()->user()?->peran?->value;

    // Tabel categories tidak punya kolom ikon → dipetakan lewat slug.
    $categoryIcons = [
        'elektronik'      => 'device-phone',
        'fashion'         => 'shopping-bag',
        'buku'            => 'book-open',
        'rumah-tangga'    => 'home',
        'olahraga'        => 'bolt',
        'makanan-minuman' => 'cup',
    ];

    $heroProducts = $latestProducts->take(4);

    $steps = [
        ['Pilih produk', 'Jelajahi katalog, cari barang, lalu masukkan ke keranjang atau beli langsung.'],
        ['Bayar via Virtual Account', 'Pilih alamat dan kurir, lalu selesaikan pembayaran dengan nomor Virtual Account.'],
        ['Penjual kirim barang', 'Penjual mengemas pesanan dan mengisi nomor resi agar bisa kamu lacak.'],
        ['Terima & beri ulasan', 'Konfirmasi barang sudah sampai, lalu beri rating bintang untuk produknya.'],
    ];

    $features = [
        ['squares-2x2', 'Katalog multi-kategori', 'Dari elektronik sampai makanan, semua mudah ditemukan lewat pencarian dan filter kategori.'],
        ['credit-card', 'Pembayaran VA otomatis', 'Nomor Virtual Account dibuat otomatis dan status pesanan langsung berubah setelah lunas.'],
        ['truck', 'Pelacakan lewat resi', 'Pantau status pesanan dari dibayar, dikirim, sampai diterima dengan nomor resi kurir.'],
        ['star', 'Ulasan & rating bintang', 'Lihat pengalaman pembeli lain sebelum membeli, dan bagikan ulasanmu setelah pesanan selesai.'],
    ];
@endphp

{{-- 1. Hero --}}
<section class="relative overflow-hidden bg-gradient-to-b from-brand-50 to-white">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-12 sm:px-6 md:py-20 lg:grid-cols-2 lg:px-8">
        <div>
            <span class="inline-flex items-center rounded-full bg-accent-100 px-3 py-1 text-xs font-semibold text-accent-700">
                Belanja &amp; berjualan jadi mudah
            </span>
            <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-gray-900 md:text-5xl">
                Temukan produk favoritmu, atau mulai
                <span class="text-brand-700">berjualan hari ini.</span>
            </h1>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-gray-600 md:text-lg">
                Katalog multi-kategori, pembayaran Virtual Account otomatis, dan pelacakan pesanan lewat nomor resi — semuanya dalam satu tempat.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <x-button size="lg" :href="route('catalog.index')">
                    Mulai Belanja
                    <x-icon name="arrow-right" class="h-5 w-5" />
                </x-button>

                @guest
                    <x-button size="lg" variant="secondary" :href="$r('register', ['peran' => 'seller'])">Mulai Berjualan</x-button>
                @endguest
                @if ($role === 'seller')
                    <x-button size="lg" variant="secondary" :href="$r('seller.products.index')">Buka Dashboard Toko</x-button>
                @endif
            </div>

            <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-gray-600">
                @foreach (['Multi-kategori', 'Bayar via VA', 'Lacak resi'] as $point)
                    <li class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                            <x-icon name="check" class="h-3.5 w-3.5" />
                        </span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Kolase produk --}}
        <div class="relative mx-auto w-full max-w-md lg:max-w-none">
            <div class="absolute -right-6 -top-6 h-40 w-40 rounded-full bg-accent-200/60 blur-2xl" aria-hidden="true"></div>
            <div class="absolute -bottom-8 -left-8 h-48 w-48 rounded-full bg-brand-200/60 blur-2xl" aria-hidden="true"></div>

            @if ($heroProducts->isNotEmpty())
                <div class="relative grid grid-cols-2 gap-4 pb-6">
                    @foreach ($heroProducts as $i => $p)
                        <a href="{{ route('catalog.show', $p) }}"
                           class="overflow-hidden rounded-2xl border border-white bg-white shadow-lg transition hover:shadow-xl {{ $i % 2 === 1 ? 'translate-y-6' : '' }}">
                            <img src="{{ $p->foto_url }}" alt="{{ $p->nama_produk }}" class="aspect-square w-full bg-gray-100 object-cover">
                            <div class="p-3">
                                <p class="line-clamp-1 text-sm font-semibold text-gray-900">{{ $p->nama_produk }}</p>
                                <p class="text-sm font-bold text-brand-700"><x-rupiah :value="$p->harga" /></p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="relative flex aspect-[4/3] items-center justify-center rounded-3xl bg-white shadow-lg">
                    <div class="text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                            <x-icon name="shopping-bag" class="h-8 w-8" />
                        </div>
                        <p class="mt-3 text-sm font-medium text-gray-600">Produk segera hadir</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- 2. Kategori --}}
@if ($categories->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
        <h2 class="text-xl font-bold text-gray-900 md:text-2xl">Jelajahi Kategori</h2>
        <p class="mt-1 text-sm text-gray-600">Pilih kategori untuk langsung melihat produknya.</p>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categories as $c)
                <a href="{{ route('catalog.index', ['kategori' => $c->slug]) }}"
                   class="group flex flex-col items-center gap-3 rounded-xl border border-gray-200 bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-100 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <x-icon :name="$categoryIcons[$c->slug] ?? 'tag'" class="h-7 w-7" />
                    </span>
                    <span class="text-sm font-semibold text-gray-900">{{ $c->nama_kategori }}</span>
                    <span class="text-xs text-gray-500">{{ $c->products_count ?? 0 }} produk</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- 3. Produk terbaru --}}
<section class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 md:pb-16 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 md:text-2xl">Produk Terbaru</h2>
            <p class="mt-1 text-sm text-gray-600">Baru ditambahkan oleh para penjual.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="shrink-0 text-sm font-semibold text-brand-700 hover:underline">Lihat semua →</a>
    </div>

    @if ($latestProducts->isNotEmpty())
        <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @else
        <x-empty-state class="mt-6" title="Belum ada produk" text="Produk akan muncul di sini setelah penjual menambahkannya." />
    @endif
</section>

{{-- 4. Cara kerja --}}
<section class="bg-brand-50">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
        <div class="text-center">
            <h2 class="text-xl font-bold text-gray-900 md:text-2xl">Cara Kerja ShopEase</h2>
            <p class="mt-1 text-sm text-gray-600">Empat langkah dari memilih barang sampai memberi ulasan.</p>
        </div>

        <ol class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $i => [$title, $text])
                <li class="text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-700 text-lg font-bold text-white">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-base font-semibold text-gray-900">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 5. Keunggulan --}}
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
    <h2 class="text-center text-xl font-bold text-gray-900 md:text-2xl">Kenapa ShopEase?</h2>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($features as [$icon, $title, $text])
            <x-card class="h-full">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                    <x-icon :name="$icon" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 text-base font-semibold text-gray-900">{{ $title }}</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $text }}</p>
            </x-card>
        @endforeach
    </div>
</section>

{{-- 6. Ajakan jadi penjual (hanya untuk tamu) --}}
@guest
    <section class="px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 rounded-2xl bg-brand-800 px-6 py-12 text-center text-white md:flex-row md:justify-between md:px-12 md:text-left">
            <div>
                <h2 class="text-2xl font-bold md:text-3xl">Punya barang untuk dijual?</h2>
                <p class="mt-2 max-w-xl text-brand-100">
                    Buka tokomu di ShopEase, unggah produk, atur stok, dan terima pesanan dengan alur pembayaran yang jelas.
                </p>
            </div>
            <x-button size="lg" variant="accent" :href="$r('register', ['peran' => 'seller'])" class="shrink-0">
                Daftar sebagai Penjual
            </x-button>
        </div>
    </section>
@endguest
@endsection
