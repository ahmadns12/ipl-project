@extends('layouts.app')

@section('title', 'Keranjang Belanja — ShopEase')

@section('content')
    <x-page-header title="Keranjang Belanja" subtitle="Periksa kembali produk pilihan Anda sebelum melanjutkan ke checkout." />

    @if ($items->isEmpty())
        <x-empty-state
            title="Keranjangmu masih kosong"
            text="Yuk, jelajahi katalog produk dan temukan barang favoritmu."
            icon="shopping-cart"
        >
            <x-button :href="route('catalog.index')">Mulai Belanja</x-button>
        </x-empty-state>
    @else
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Daftar Item Keranjang --}}
            <div class="space-y-4 lg:col-span-2">
                @foreach ($items as $item)
                    @php
                        $product = $item->product;
                        $stokHabis = ! $product || $product->trashed() || $product->stok < 1;
                    @endphp
                    <x-card padding="p-4 sm:p-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <a href="{{ $product ? route('catalog.show', $product) : '#' }}" class="shrink-0">
                                <img
                                    src="{{ $product?->foto_url ?? asset('images/no-image.png') }}"
                                    alt="{{ $product?->nama_produk ?? 'Produk' }}"
                                    class="aspect-square h-24 w-24 rounded-xl border border-gray-200 object-cover"
                                >
                            </a>

                            <div class="min-w-0 flex-1 space-y-1">
                                <a href="{{ $product ? route('catalog.show', $product) : '#' }}"
                                   class="line-clamp-2 text-base font-semibold text-gray-900 hover:text-brand-700">
                                    {{ $product?->nama_produk ?? 'Produk tidak tersedia' }}
                                </a>
                                <p class="text-xs text-gray-500">
                                    Toko: {{ $product?->seller?->nama ?? '-' }}
                                </p>
                                <p class="text-sm font-bold text-brand-700">
                                    <x-rupiah :value="$product?->harga ?? 0" />
                                </p>
                                @if ($stokHabis)
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">
                                        Stok habis
                                    </span>
                                @else
                                    <p class="text-xs text-gray-500">Tersedia: {{ $product->stok }} unit</p>
                                @endif
                            </div>

                            {{-- Kontrol Qty & Hapus --}}
                            <div class="flex items-center justify-between gap-4 border-t border-gray-100 pt-3 sm:flex-col sm:items-end sm:border-t-0 sm:pt-0">
                                <div class="flex items-center gap-1.5">
                                    {{-- Kurangi Qty --}}
                                    <form method="POST" action="{{ route('cart.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="jumlah" value="{{ max(1, $item->jumlah - 1) }}">
                                        <button
                                            type="submit"
                                            @disabled($item->jumlah <= 1)
                                            aria-label="Kurangi jumlah"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            <x-icon name="minus" class="h-4 w-4" />
                                        </button>
                                    </form>

                                    <span class="min-w-[2.25rem] text-center text-sm font-semibold text-gray-900">
                                        {{ $item->jumlah }}
                                    </span>

                                    {{-- Tambah Qty --}}
                                    <form method="POST" action="{{ route('cart.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="jumlah" value="{{ $item->jumlah + 1 }}">
                                        <button
                                            type="submit"
                                            @disabled($stokHabis || $item->jumlah >= $product->stok)
                                            aria-label="Tambah jumlah"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            <x-icon name="plus" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">Subtotal</p>
                                        <p class="text-sm font-bold text-gray-900">
                                            <x-rupiah :value="$item->subtotal" />
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('cart.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                aria-label="Hapus item"
                                                class="rounded-lg p-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>

            {{-- Ringkasan Belanja --}}
            <div>
                <x-card class="sticky top-24 space-y-4">
                    <h2 class="border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Ringkasan Belanja</h2>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Total Item</span>
                        <span class="font-medium text-gray-900">{{ $items->sum('jumlah') }} barang</span>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-sm font-semibold text-gray-900">Subtotal</span>
                        <span class="text-xl font-extrabold text-brand-700">
                            <x-rupiah :value="$subtotal" />
                        </span>
                    </div>

                    <p class="text-xs text-gray-500">Ongkir dihitung saat checkout berdasarkan kurir pilihan Anda.</p>

                    <x-button :href="route('checkout.show', ['mode' => 'cart'])" variant="primary" size="lg" class="w-full">
                        <span>Checkout</span>
                        <x-icon name="arrow-right" class="h-5 w-5" />
                    </x-button>

                    <a href="{{ route('catalog.index') }}" class="block text-center text-sm font-medium text-brand-700 hover:underline">
                        Lanjut Belanja
                    </a>
                </x-card>
            </div>
        </div>
    @endif
@endsection
