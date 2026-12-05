@extends('layouts.app')

@section('title', 'Pembayaran ' . $invoice . ' — ShopEase')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header title="Pembayaran Pesanan" :subtitle="'Nomor Invoice: ' . $invoice">
            <x-status-badge :status="$status" />
        </x-page-header>

        {{-- Kartu Utama Pembayaran --}}
        <x-card>
            @if ($status === 'pending_payment')
                <div class="space-y-6">
                    <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Tagihan</p>
                            <p class="mt-1 text-2xl font-extrabold text-brand-700">
                                <x-rupiah :value="$total" />
                            </p>
                        </div>

                        <div
                            class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-left sm:text-right"
                            x-data="{
                                deadline: {{ $batas ? $batas->timestamp * 1000 : 0 }},
                                display: '00:00:00',
                                tick() {
                                    if (!this.deadline) return;
                                    const diff = Math.max(0, Math.floor((this.deadline - Date.now()) / 1000));
                                    const h = String(Math.floor(diff / 3600)).padStart(2, '0');
                                    const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                                    const s = String(diff % 60).padStart(2, '0');
                                    this.display = `${h}:${m}:${s}`;
                                }
                            }"
                            x-init="tick(); setInterval(() => tick(), 1000)"
                        >
                            <p class="text-xs font-medium text-amber-800">Batas Waktu Pembayaran</p>
                            <p class="font-mono text-lg font-bold text-amber-900" x-text="display"></p>
                            @if ($batas)
                                <p class="text-xs text-amber-700">Bayar sebelum {{ $batas->translatedFormat('d F Y, H:i') }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Nomor Virtual Account --}}
                    <div
                        class="rounded-xl border border-gray-200 bg-gray-50 p-5 text-center"
                        x-data="{ copied: false }"
                    >
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Nomor Virtual Account</p>
                        <p class="mt-2 font-mono text-2xl font-bold tracking-wider text-gray-900 sm:text-3xl">
                            {{ $va }}
                        </p>
                        <div class="mt-3">
                            <button
                                type="button"
                                @click="navigator.clipboard?.writeText('{{ $va }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100"
                            >
                                <span x-text="copied ? 'Tersalin!' : 'Salin Nomor VA'"></span>
                            </button>
                        </div>
                    </div>

                    <x-alert type="info">
                        Ini adalah simulasi pembayaran untuk keperluan demo. Tekan tombol <strong>Simulasi Bayar</strong> di bawah untuk menyelesaikan pembayaran secara otomatis.
                    </x-alert>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <form method="POST" action="{{ route('payment.simulate', $invoice) }}" class="flex-1">
                            @csrf
                            <x-button type="submit" variant="primary" size="lg" class="w-full">
                                <x-icon name="credit-card" class="h-5 w-5" />
                                <span>Simulasi Bayar</span>
                            </x-button>
                        </form>

                        <form method="POST" action="{{ route('payment.cancel', $invoice) }}"
                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            <x-button type="submit" variant="danger" size="lg" class="w-full sm:w-auto">
                                Batalkan Pesanan
                            </x-button>
                        </form>
                    </div>
                </div>
            @elseif ($status === 'paid')
                <div class="py-6 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-700">
                        <x-icon name="check" class="h-7 w-7" />
                    </div>
                    <h2 class="mt-4 text-xl font-bold text-gray-900">Pembayaran Berhasil!</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Terima kasih, pesanan Anda senilai <strong class="text-gray-900"><x-rupiah :value="$total" /></strong> telah lunas dan akan segera diproses penjual.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <x-button :href="route('orders.index')" variant="primary">Lihat Pesanan</x-button>
                        <x-button :href="route('invoice.show', $invoice)" variant="secondary">Lihat Invoice</x-button>
                    </div>
                </div>
            @else
                <div class="py-6 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-700">
                        <x-icon name="x-mark" class="h-7 w-7" />
                    </div>
                    <h2 class="mt-4 text-xl font-bold text-gray-900">Pesanan Dibatalkan</h2>
                    <p class="mt-1 text-sm text-gray-600">Pesanan untuk invoice {{ $invoice }} telah dibatalkan atau melewati batas waktu pembayaran.</p>
                    <div class="mt-6">
                        <x-button :href="route('catalog.index')" variant="primary">Belanja Lagi</x-button>
                    </div>
                </div>
            @endif
        </x-card>

        {{-- Daftar Item Pesanan --}}
        <x-card>
            <h2 class="mb-4 border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Rincian Item Pesanan</h2>
            <div class="divide-y divide-gray-100">
                @foreach ($orders as $order)
                    <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                        @if ($order->product)
                            <img src="{{ $order->product->foto_url }}" alt="{{ $order->product->nama_produk }}"
                                 class="aspect-square h-14 w-14 shrink-0 rounded-lg border border-gray-200 object-cover">
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-1 text-sm font-semibold text-gray-900">
                                {{ $order->product?->nama_produk ?? 'Produk tidak tersedia' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $order->jumlah }} × <x-rupiah :value="$order->harga_satuan" />
                            </p>
                        </div>
                        <p class="text-sm font-bold text-gray-900">
                            <x-rupiah :value="$order->total_harga" />
                        </p>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>
@endsection
