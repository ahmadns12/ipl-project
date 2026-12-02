@extends('layouts.dashboard')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' — ShopEase')

@section('content')
    <x-page-header :title="'Detail Pesanan'" :subtitle="'Invoice: ' . $order->invoice_number">
        <x-button :href="route('seller.orders.index', ['status' => $order->status === 'paid' ? 'paid' : $order->status])" variant="secondary">
            Kembali
        </x-button>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Kolom Kiri: Rincian Produk & Pengiriman --}}
        <div class="space-y-6 lg:col-span-2">
            <x-card>
                <div class="mb-4 flex items-center justify-between gap-2 border-b border-gray-100 pb-3">
                    <h2 class="text-base font-bold text-gray-900">Informasi Produk</h2>
                    <x-status-badge :status="$order->status" :for-seller="true" />
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    @if ($order->product)
                        <img src="{{ $order->product->foto_url }}" alt="{{ $order->product->nama_produk }}"
                             class="aspect-square h-20 w-20 shrink-0 rounded-xl border border-gray-200 object-cover">
                    @endif
                    <div class="flex-1 space-y-1">
                        <p class="text-base font-semibold text-gray-900">
                            {{ $order->product?->nama_produk ?? 'Produk tidak tersedia' }}
                        </p>
                        <p class="text-sm text-gray-600">
                            {{ $order->jumlah }} × <x-rupiah :value="$order->harga_satuan" />
                        </p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-xs text-gray-500">Total Tagihan</p>
                        <p class="text-lg font-bold text-brand-700">
                            <x-rupiah :value="$order->total_harga" />
                        </p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <h2 class="mb-4 border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Informasi Pembeli & Pengiriman</h2>

                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Nama Pembeli</dt>
                        <dd class="mt-1 font-semibold text-gray-900">{{ $order->buyer?->nama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Nomor Telepon</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $order->buyer?->nomor_telepon ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Kurir Ekspedisi</dt>
                        <dd class="mt-1 font-semibold uppercase text-gray-900">{{ $order->kurir }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Tanggal Pesanan</dt>
                        <dd class="mt-1 text-gray-700">{{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Alamat Pengiriman</dt>
                        <dd class="mt-1 leading-relaxed text-gray-700">{{ $order->alamat_pengiriman }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        {{-- Kolom Kanan: Aksi Pengiriman / Status Resi --}}
        <div class="space-y-6">
            <x-card>
                <h2 class="mb-4 border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Pengiriman & Nomor Resi</h2>

                @if ($order->status === 'paid')
                    <x-alert type="info" class="mb-4">
                        Pesanan sudah dibayar oleh pembeli. Segera kemas paket dan masukkan nomor resi pengiriman.
                    </x-alert>

                    <form method="POST" action="{{ route('seller.orders.ship', $order) }}" class="space-y-4">
                        @csrf
                        <x-input
                            name="nomor_resi"
                            label="Nomor Resi Pengiriman"
                            placeholder="JNE-9912048"
                            :required="true"
                            help="Wajib diisi; hanya huruf, angka, dan tanda hubung (-)."
                        />
                        <x-button type="submit" variant="primary" class="w-full">
                            <x-icon name="truck" class="h-5 w-5" />
                            <span>Kirim Barang</span>
                        </x-button>
                    </form>
                @else
                    <div class="space-y-4 text-sm">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Status Saat Ini</p>
                            <div class="mt-1.5">
                                <x-status-badge :status="$order->status" :for-seller="true" />
                            </div>
                        </div>

                        @if ($order->nomor_resi)
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3.5">
                                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Nomor Resi</p>
                                <p class="mt-1 font-mono text-base font-bold tracking-wider text-gray-900">
                                    {{ $order->nomor_resi }}
                                </p>
                            </div>
                        @endif

                        @if ($order->shipped_at)
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Dikirim Pada</p>
                                <p class="mt-1 text-gray-700">{{ $order->shipped_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        @endif

                        @if ($order->completed_at)
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Selesai Pada</p>
                                <p class="mt-1 text-gray-700">{{ $order->completed_at->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </x-card>
        </div>
    </div>
@endsection
