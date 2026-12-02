@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk — ShopEase')

@section('content')
    <x-page-header title="Pesanan Masuk" subtitle="Pantau pesanan pembeli dan input nomor resi untuk pengiriman." />

    @php
        $tabs = [
            'paid'      => ['label' => 'Perlu Dikirim', 'count' => $jumlahBaru ?? 0],
            'shipped'   => ['label' => 'Dikirim', 'count' => 0],
            'completed' => ['label' => 'Selesai', 'count' => 0],
        ];
        $emptyMessages = [
            'paid'      => 'Belum ada pesanan yang perlu dikirim.',
            'shipped'   => 'Belum ada pesanan yang sedang dalam pengiriman.',
            'completed' => 'Belum ada pesanan yang selesai.',
        ];
    @endphp

    {{-- Tab Status --}}
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex gap-6 overflow-x-auto" aria-label="Filter status pesanan">
            @foreach ($tabs as $key => $tab)
                @php $isActive = $status === $key; @endphp
                <a href="{{ route('seller.orders.index', ['status' => $key]) }}"
                   class="inline-flex shrink-0 items-center gap-2 border-b-2 px-1 py-3 text-sm font-medium transition {{ $isActive ? 'border-brand-700 font-semibold text-brand-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    <span>{{ $tab['label'] }}</span>
                    @if ($key === 'paid' && $tab['count'] > 0)
                        <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1.5 text-xs font-bold text-gray-900">
                            {{ $tab['count'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    @if ($orders->isEmpty())
        <x-empty-state
            :title="$emptyMessages[$status] ?? 'Belum ada pesanan'"
            text="Pesanan baru yang sudah dibayar pembeli akan muncul di sini."
            icon="truck"
        />
    @else
        {{-- Tabel Desktop --}}
        <x-card padding="p-0" class="hidden overflow-hidden md:block">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Invoice</th>
                            <th class="px-5 py-3.5 font-semibold">Pembeli</th>
                            <th class="px-5 py-3.5 font-semibold">Produk</th>
                            <th class="px-5 py-3.5 font-semibold">Qty</th>
                            <th class="px-5 py-3.5 font-semibold">Total</th>
                            <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                            <th class="px-5 py-3.5 font-semibold">Status</th>
                            <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-gray-900">
                                    {{ $order->invoice_number }}
                                </td>
                                <td class="px-5 py-3.5 text-gray-700">
                                    {{ $order->buyer?->nama ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        @if ($order->product)
                                            <img src="{{ $order->product->foto_url }}" alt="{{ $order->product->nama_produk }}"
                                                 class="aspect-square h-10 w-10 shrink-0 rounded-lg border border-gray-200 object-cover">
                                        @endif
                                        <span class="line-clamp-1 font-medium text-gray-900">
                                            {{ $order->product?->nama_produk ?? 'Produk tidak tersedia' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-gray-700">{{ $order->jumlah }}</td>
                                <td class="px-5 py-3.5 font-semibold text-gray-900">
                                    <x-rupiah :value="$order->total_harga" />
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-500">
                                    {{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$order->status" :for-seller="true" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-button :href="route('seller.orders.show', $order)" variant="secondary" size="sm">
                                        Detail
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        {{-- Kartu Mobile --}}
        <div class="space-y-3 md:hidden">
            @foreach ($orders as $order)
                <x-card padding="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-semibold text-gray-900">{{ $order->invoice_number }}</span>
                        <x-status-badge :status="$order->status" :for-seller="true" />
                    </div>
                    <div class="mt-3 flex gap-3">
                        @if ($order->product)
                            <img src="{{ $order->product->foto_url }}" alt="{{ $order->product->nama_produk }}"
                                 class="aspect-square h-14 w-14 shrink-0 rounded-lg border border-gray-200 object-cover">
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-1 text-sm font-semibold text-gray-900">{{ $order->product?->nama_produk ?? '-' }}</p>
                            <p class="text-xs text-gray-500">Pembeli: {{ $order->buyer?->nama ?? '-' }} · Qty: {{ $order->jumlah }}</p>
                            <p class="mt-1 text-sm font-bold text-brand-700"><x-rupiah :value="$order->total_harga" /></p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-xs text-gray-500">{{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</span>
                        <x-button :href="route('seller.orders.show', $order)" variant="secondary" size="sm">Detail</x-button>
                    </div>
                </x-card>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
