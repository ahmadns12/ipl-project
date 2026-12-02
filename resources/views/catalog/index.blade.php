@extends('layouts.app')

@php
    $activeCategory = $categories->firstWhere('slug', request('kategori'));
@endphp

@section('title', ($activeCategory ? $activeCategory->nama_kategori : 'Katalog Produk') . ' — ShopEase')

@section('content')
@php
    // Pertahankan pencarian & urutan saat berpindah kategori.
    $keep = fn (array $extra = []) => array_filter(
        array_merge(['q' => request('q'), 'sort' => request('sort')], $extra),
        fn ($v) => filled($v)
    );

    $sorts = ['terbaru' => 'Terbaru', 'termurah' => 'Harga terendah', 'termahal' => 'Harga tertinggi'];
    $hasFilter = filled(request('q')) || filled(request('kategori')) || filled(request('sort'));

    $chip       = 'whitespace-nowrap rounded-full border px-4 py-1.5 text-sm font-medium transition';
    $chipActive = 'border-brand-700 bg-brand-700 text-white';
    $chipIdle   = 'border-gray-300 bg-white text-gray-700 hover:border-brand-500 hover:text-brand-700';

    $item       = 'block rounded-lg px-3 py-2 text-sm transition';
    $itemActive = 'bg-brand-50 font-semibold text-brand-700';
    $itemIdle   = 'text-gray-700 hover:bg-gray-50';
@endphp

{{-- Judul --}}
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">{{ $activeCategory?->nama_kategori ?? 'Katalog Produk' }}</h1>
    <p class="mt-1 text-sm text-gray-600">
        Menampilkan {{ $products->total() }} produk
        @if (filled(request('q')))
            untuk “<span class="font-medium text-gray-800">{{ request('q') }}</span>”
        @endif
    </p>
</div>

{{-- Cari + urutkan --}}
<form method="GET" action="{{ route('catalog.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row" role="search">
    @if (filled(request('kategori')))
        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    @endif

    <div class="relative flex-1">
        <label for="catalog-q" class="sr-only">Cari produk</label>
        <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
        <input id="catalog-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk…"
               class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-3 text-sm placeholder:text-gray-500 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
    </div>

    <div class="flex gap-3">
        <label for="catalog-sort" class="sr-only">Urutkan</label>
        <select id="catalog-sort" name="sort" onchange="this.form.submit()"
                class="flex-1 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30 sm:flex-none">
            @foreach ($sorts as $value => $label)
                <option value="{{ $value }}" @selected(request('sort', 'terbaru') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-button type="submit">Cari</x-button>
    </div>
</form>

{{-- Kategori (mobile: chip yang bisa digeser) --}}
<nav class="-mx-4 mb-6 flex gap-2 overflow-x-auto px-4 pb-2 lg:hidden" aria-label="Kategori">
    <a href="{{ route('catalog.index', $keep()) }}" class="{{ $chip }} {{ blank(request('kategori')) ? $chipActive : $chipIdle }}">Semua</a>
    @foreach ($categories as $c)
        <a href="{{ route('catalog.index', $keep(['kategori' => $c->slug])) }}"
           class="{{ $chip }} {{ request('kategori') === $c->slug ? $chipActive : $chipIdle }}">{{ $c->nama_kategori }}</a>
    @endforeach
</nav>

<div class="lg:grid lg:grid-cols-[14rem_1fr] lg:gap-8">
    {{-- Sidebar kategori (desktop) --}}
    <aside class="hidden lg:block">
        <div class="sticky top-24 rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
            <h2 class="px-3 pb-2 pt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Kategori</h2>
            <nav class="space-y-0.5" aria-label="Kategori">
                <a href="{{ route('catalog.index', $keep()) }}" class="{{ $item }} {{ blank(request('kategori')) ? $itemActive : $itemIdle }}">Semua Kategori</a>
                @foreach ($categories as $c)
                    <a href="{{ route('catalog.index', $keep(['kategori' => $c->slug])) }}"
                       class="{{ $item }} {{ request('kategori') === $c->slug ? $itemActive : $itemIdle }}">{{ $c->nama_kategori }}</a>
                @endforeach
            </nav>
        </div>
    </aside>

    {{-- Hasil --}}
    <section aria-label="Daftar produk">
        @if ($products->isNotEmpty())
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <x-empty-state icon="magnifying-glass" title="Produk tidak ditemukan"
                           text="Coba kata kunci lain atau pilih kategori yang berbeda.">
                @if ($hasFilter)
                    <x-button variant="secondary" :href="route('catalog.index')">Reset pencarian</x-button>
                @endif
            </x-empty-state>
        @endif
    </section>
</div>
@endsection
