@extends('layouts.app')

@section('title', 'Checkout — ShopEase')

@section('content')
    @php
        $storeCount = collect($items)->pluck('product.id_seller')->unique()->count();
        $firstCourier = old('kurir', array_key_first($couriers));
        $courierRates = collect($couriers)->mapWithKeys(fn ($c, $k) => [$k => (int) $c['tarif']])->all();
    @endphp

    <x-page-header title="Checkout" subtitle="Lengkapi alamat pengiriman dan pilih kurir sebelum membuat pesanan." />

    <form
        method="POST"
        action="{{ route('checkout.store') }}"
        x-data="{
            kurir: @js($firstCourier),
            rates: @js($courierRates),
            subtotal: {{ (int) $subtotal }},
            storeCount: {{ $storeCount }},
            get ongkir() {
                return (this.rates[this.kurir] ?? 0) * this.storeCount;
            },
            get total() {
                return this.subtotal + this.ongkir;
            },
            rupiah(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            }
        }"
    >
        @csrf
        <input type="hidden" name="mode" value="{{ $mode }}">

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Kolom Kiri: Langkah Bernomor --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- Langkah 1: Alamat Pengiriman --}}
                <x-card>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">1</span>
                        <h2 class="text-base font-bold text-gray-900">Alamat Pengiriman</h2>
                    </div>

                    <x-textarea
                        name="alamat_pengiriman"
                        label="Alamat Lengkap Penerima"
                        rows="3"
                        :value="$user->alamat"
                        :required="true"
                        placeholder="Masukkan alamat lengkap (jalan, nomor rumah, kelurahan, kecamatan, kota, kode pos)…"
                        help="Minimal 10 karakter agar paket dapat dikirim dengan tepat."
                    />
                </x-card>

                {{-- Langkah 2: Pilih Kurir --}}
                <x-card>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">2</span>
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Pilih Kurir Pengiriman</h2>
                            <p class="text-xs text-gray-500">Ongkir dihitung per toko ({{ $storeCount }} toko dalam pesanan ini).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        @foreach ($couriers as $key => $courier)
                            <label
                                :class="kurir === '{{ $key }}' ? 'border-brand-700 bg-brand-50/50 ring-2 ring-brand-500/30' : 'border-gray-200 bg-white hover:border-gray-300'"
                                class="flex cursor-pointer flex-col justify-between rounded-xl border p-4 transition"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $courier['nama'] }}</p>
                                        <p class="mt-1 text-xs text-gray-500">Tarif per toko</p>
                                    </div>
                                    <input
                                        type="radio"
                                        name="kurir"
                                        value="{{ $key }}"
                                        x-model="kurir"
                                        class="mt-0.5 h-4 w-4 border-gray-300 text-brand-700 focus:ring-brand-500"
                                    >
                                </div>
                                <p class="mt-3 text-sm font-bold text-brand-700">
                                    <x-rupiah :value="$courier['tarif']" />
                                </p>
                            </label>
                        @endforeach
                    </div>

                    @error('kurir')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </x-card>

                {{-- Langkah 3: Tinjau Pesanan --}}
                <x-card>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-bold text-white">3</span>
                        <h2 class="text-base font-bold text-gray-900">Tinjau Pesanan</h2>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach ($items as $item)
                            @php
                                $product = $item['product'];
                                $jumlah = (int) $item['jumlah'];
                                $itemSubtotal = $product->harga * $jumlah;
                            @endphp
                            <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                                <img
                                    src="{{ $product->foto_url }}"
                                    alt="{{ $product->nama_produk }}"
                                    class="aspect-square h-16 w-16 shrink-0 rounded-lg border border-gray-200 object-cover"
                                >
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 text-sm font-semibold text-gray-900">{{ $product->nama_produk }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $jumlah }} × <x-rupiah :value="$product->harga" />
                                    </p>
                                </div>
                                <p class="text-sm font-bold text-gray-900">
                                    <x-rupiah :value="$itemSubtotal" />
                                </p>
                            </div>
                        @endforeach
                    </div>
                </x-card>

                <div>
                    <a href="{{ route('cart.index') }}" class="text-sm font-medium text-brand-700 hover:underline">
                        ← Kembali ke keranjang
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Pembayaran --}}
            <div>
                <x-card class="sticky top-24 space-y-4">
                    <h2 class="border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Ringkasan Tagihan</h2>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Subtotal Produk</span>
                            <span class="font-medium text-gray-900"><x-rupiah :value="$subtotal" /></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Ongkir ({{ $storeCount }} toko)</span>
                            <span class="font-medium text-gray-900" x-text="rupiah(ongkir)"></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-sm font-bold text-gray-900">Total Bayar</span>
                        <span class="text-xl font-extrabold text-brand-700" x-text="rupiah(total)"></span>
                    </div>

                    <x-button type="submit" variant="primary" size="lg" class="w-full">
                        Buat Pesanan & Bayar
                    </x-button>
                </x-card>
            </div>
        </div>
    </form>
@endsection
