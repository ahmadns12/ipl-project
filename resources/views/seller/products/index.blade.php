@extends('layouts.dashboard')

@section('title', 'Produk Saya — ShopEase')

@section('content')
    <x-page-header title="Produk Saya" subtitle="Kelola katalog, harga, dan stok barang di toko Anda.">
        <x-button :href="route('seller.products.create')">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Produk</span>
        </x-button>
    </x-page-header>

    {{-- Pencarian --}}
    <x-card class="mb-6">
        <form method="GET" action="{{ route('seller.products.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari nama produk di toko Anda…"
                    class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500"
                >
            </div>
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="primary">Cari</x-button>
                @if (request('q'))
                    <x-button :href="route('seller.products.index')" variant="secondary">Reset</x-button>
                @endif
            </div>
        </form>
    </x-card>

    @if ($products->isEmpty())
        <x-empty-state
            :title="request('q') ? 'Produk tidak ditemukan' : 'Belum ada produk'"
            :text="request('q') ? 'Tidak ada produk yang cocok dengan kata kunci pencarian Anda.' : 'Mulai tambahkan produk pertama agar pembeli dapat berbelanja di toko Anda.'"
            icon="shopping-bag"
        >
            @if (request('q'))
                <x-button :href="route('seller.products.index')" variant="secondary">Lihat Semua Produk</x-button>
            @else
                <x-button :href="route('seller.products.create')">Tambah Produk</x-button>
            @endif
        </x-empty-state>
    @else
        {{-- Tampilan Tabel (Desktop / Tablet) --}}
        <x-card padding="p-0" class="hidden overflow-hidden md:block">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Produk</th>
                            <th class="px-5 py-3.5 font-semibold">Kategori</th>
                            <th class="px-5 py-3.5 font-semibold">Harga</th>
                            <th class="px-5 py-3.5 font-semibold">Stok</th>
                            <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($products as $product)
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $product->foto_url }}" alt="{{ $product->nama_produk }}"
                                             class="aspect-square h-12 w-12 shrink-0 rounded-lg border border-gray-200 object-cover">
                                        <span class="line-clamp-2 font-semibold text-gray-900">{{ $product->nama_produk }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-gray-600">
                                    {{ $product->category?->nama_kategori ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-gray-900">
                                    <x-rupiah :value="$product->harga" />
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($product->stok === 0)
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">
                                            Habis (0)
                                        </span>
                                    @elseif ($product->stok <= 5)
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                            Menipis ({{ $product->stok }})
                                        </span>
                                    @else
                                        <span class="font-medium text-gray-700">{{ $product->stok }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <x-button :href="route('seller.products.edit', $product)" variant="secondary" size="sm">
                                            Edit
                                        </x-button>
                                        <form method="POST" action="{{ route('seller.products.destroy', $product) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="danger" size="sm">
                                                Hapus
                                            </x-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        {{-- Tampilan Kartu (Mobile) --}}
        <div class="space-y-3 md:hidden">
            @foreach ($products as $product)
                <x-card padding="p-4">
                    <div class="flex gap-3">
                        <img src="{{ $product->foto_url }}" alt="{{ $product->nama_produk }}"
                             class="aspect-square h-16 w-16 shrink-0 rounded-lg border border-gray-200 object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-2 text-sm font-semibold text-gray-900">{{ $product->nama_produk }}</p>
                            <p class="mt-0.5 text-xs text-gray-500">{{ $product->category?->nama_kategori ?? '-' }}</p>
                            <p class="mt-1 text-sm font-bold text-brand-700"><x-rupiah :value="$product->harga" /></p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3">
                        <div>
                            @if ($product->stok === 0)
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">Habis (0)</span>
                            @elseif ($product->stok <= 5)
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Menipis ({{ $product->stok }})</span>
                            @else
                                <span class="text-xs text-gray-600">Stok: <strong class="text-gray-900">{{ $product->stok }}</strong></span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <x-button :href="route('seller.products.edit', $product)" variant="secondary" size="sm">Edit</x-button>
                            <form method="POST" action="{{ route('seller.products.destroy', $product) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                            </form>
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
@endsection
