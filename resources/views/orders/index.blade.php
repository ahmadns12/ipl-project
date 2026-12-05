@extends('layouts.app')

@section('title', 'Riwayat Pesanan — ShopEase')

@section('content')
    <x-page-header title="Riwayat Pesanan" subtitle="Pantau status pembayaran, pengiriman, dan beri ulasan untuk pesanan Anda." />

    @php
        $currentStatus = request('status');
        $tabs = [
            ''                => 'Semua',
            'pending_payment' => 'Menunggu Pembayaran',
            'paid'            => 'Dibayar',
            'shipped'         => 'Dikirim',
            'completed'       => 'Selesai',
            'cancelled'       => 'Dibatalkan',
        ];
    @endphp

    {{-- Tab Filter Status --}}
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex gap-6 overflow-x-auto" aria-label="Filter status pesanan">
            @foreach ($tabs as $key => $label)
                @php $isActive = (string) $currentStatus === (string) $key; @endphp
                <a href="{{ route('orders.index', $key !== '' ? ['status' => $key] : []) }}"
                   class="shrink-0 border-b-2 px-1 py-3 text-sm font-medium transition {{ $isActive ? 'border-brand-700 font-semibold text-brand-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    @if ($orders->isEmpty())
        <x-empty-state
            title="Belum ada pesanan"
            text="Anda belum memiliki pesanan pada kategori status ini."
            icon="shopping-bag"
        >
            <x-button :href="route('catalog.index')">Mulai Belanja</x-button>
        </x-empty-state>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <x-card padding="p-4 sm:p-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                            <span class="font-mono font-semibold text-gray-900">{{ $order->invoice_number }}</span>
                            <span>•</span>
                            <span>{{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</span>
                        </div>
                        <x-status-badge :status="$order->status" />
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            @if ($order->product)
                                <img src="{{ $order->product->foto_url }}" alt="{{ $order->product->nama_produk }}"
                                     class="aspect-square h-16 w-16 shrink-0 rounded-lg border border-gray-200 object-cover">
                            @endif
                            <div class="min-w-0 space-y-1">
                                <p class="line-clamp-2 text-sm font-semibold text-gray-900">
                                    {{ $order->product?->nama_produk ?? 'Produk tidak tersedia' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Toko: {{ $order->product?->seller?->nama ?? '-' }} · {{ $order->jumlah }} × <x-rupiah :value="$order->harga_satuan" />
                                </p>
                                <p class="text-sm font-bold text-brand-700">
                                    Total: <x-rupiah :value="$order->total_harga" />
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                            @if ($order->status === 'pending_payment')
                                <x-button :href="route('payment.show', $order->invoice_number)" variant="primary" size="sm">
                                    Bayar
                                </x-button>
                            @endif

                            @if ($order->status === 'completed' && $order->review === null)
                                <x-button :href="route('orders.show', $order)" variant="accent" size="sm">
                                    Beri Ulasan
                                </x-button>
                            @endif

                            <x-button :href="route('orders.show', $order)" variant="secondary" size="sm">
                                Detail
                            </x-button>
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
