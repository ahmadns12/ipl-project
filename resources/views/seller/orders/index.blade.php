@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk — Seller ShopEase')

@php
    $tabs = [
        'paid'      => ['Perlu Dikirim', 'Belum ada pesanan yang perlu dikirim.'],
        'shipped'   => ['Dikirim', 'Belum ada pesanan yang sedang dikirim.'],
        'completed' => ['Selesai', 'Belum ada pesanan yang selesai.'],
    ];
@endphp

@section('content')
<x-page-header title="Pesanan Masuk" subtitle="Proses pesanan yang sudah dibayar pembeli." />

<div class="mb-6 border-b border-gray-200">
    <nav class="-mb-px flex gap-1 overflow-x-auto" aria-label="Filter status pesanan">
        @foreach ($tabs as $key => [$label])
            @php $active = $status === $key; @endphp
            <a href="{{ route('seller.orders.index', ['status' => $key]) }}" @if ($active) aria-current="page" @endif
               class="flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-3 text-sm font-medium transition {{ $active ? 'border-brand-700 font-semibold text-brand-700' : 'border-transparent text-gray-600 hover:border-gray-300 hover:text-gray-900' }}">
                {{ $label }}
                @if ($key === 'paid' && $jumlahBaru > 0)
                    <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-gray-900">{{ $jumlahBaru }}</span>
                @endif
            </a>
        @endforeach
    </nav>
</div>

@if ($orders->isEmpty())
    <x-empty-state :title="$tabs[$status][1] ?? 'Belum ada pesanan'" icon="clipboard-list" />
@else
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3">Invoice</th>
                        <th scope="col" class="px-4 py-3">Pembeli</th>
                        <th scope="col" class="px-4 py-3">Produk</th>
                        <th scope="col" class="px-4 py-3 text-right">Qty</th>
                        <th scope="col" class="px-4 py-3 text-right">Total</th>
                        <th scope="col" class="px-4 py-3">Tanggal</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $order->invoice_number }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $order->buyer?->nama }}</td>
                            <td class="max-w-[14rem] truncate px-4 py-3 text-gray-700" title="{{ $order->product?->nama_produk }}">{{ $order->product?->nama_produk }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">{{ $order->jumlah }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-900"><x-rupiah :value="$order->total_harga" /></td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $order->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$order->status" for-seller /></td>
                            <td class="px-4 py-3 text-right">
                                <x-button :href="route('seller.orders.show', $order)" variant="secondary" size="sm">Detail</x-button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
