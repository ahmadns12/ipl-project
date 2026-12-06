@extends('layouts.dashboard')

@section('title', 'Rekap Transaksi — Admin ShopEase')

@php
    $statusLabels = [
        'pending_payment' => 'Menunggu Pembayaran',
        'paid'            => 'Dibayar',
        'shipped'         => 'Dikirim',
        'completed'       => 'Selesai',
        'cancelled'       => 'Dibatalkan',
    ];
    $hasFilter = request()->filled('status') || request()->filled('from') || request()->filled('to');
@endphp

@section('content')
<x-page-header title="Rekap Transaksi" subtitle="Ringkasan seluruh pesanan di ShopEase." />

{{-- Ringkasan --}}
<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-card>
        <p class="text-sm text-gray-600">Jumlah pesanan</p>
        <p class="mt-1 text-2xl font-bold text-gray-900">{{ number_format((int) ($ringkasan['jumlah_order'] ?? 0), 0, ',', '.') }}</p>
    </x-card>
    <x-card>
        <p class="text-sm text-gray-600">Omzet (pesanan selesai)</p>
        <p class="mt-1 text-2xl font-bold text-brand-700"><x-rupiah :value="$ringkasan['omzet'] ?? 0" /></p>
    </x-card>
    <x-card class="sm:col-span-2">
        <p class="text-sm text-gray-600">Per status</p>
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach ($statusLabels as $key => $label)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-50 py-1 pl-1 pr-3 text-xs text-gray-700 ring-1 ring-gray-200">
                    <x-status-badge :status="$key" />
                    <span class="font-semibold">{{ (int) ($ringkasan['per_status'][$key] ?? 0) }}</span>
                </span>
            @endforeach
        </div>
    </x-card>
</div>

{{-- Filter --}}
<x-card class="mb-6">
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto] lg:items-end">
        <x-select name="status" label="Status">
            <option value="">Semua status</option>
            @foreach ($statuses as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $statusLabels[$st] ?? $st }}</option>
            @endforeach
        </x-select>
        <x-input name="from" type="date" label="Dari tanggal" :value="request('from')" />
        <x-input name="to" type="date" label="Sampai tanggal" :value="request('to')" />
        <div class="flex gap-2">
            <x-button type="submit"><x-icon name="magnifying-glass" class="h-4 w-4" /> Terapkan</x-button>
            @if ($hasFilter)
                <x-button :href="route('admin.transactions.index')" variant="secondary">Reset</x-button>
            @endif
        </div>
    </form>
</x-card>

@if ($orders->isEmpty())
    <x-empty-state title="Tidak ada transaksi" text="Belum ada pesanan yang cocok dengan filter ini." icon="clipboard-list" />
@else
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3">Invoice</th>
                        <th scope="col" class="px-4 py-3">Tanggal</th>
                        <th scope="col" class="px-4 py-3">Pembeli</th>
                        <th scope="col" class="px-4 py-3">Produk</th>
                        <th scope="col" class="px-4 py-3">Penjual</th>
                        <th scope="col" class="px-4 py-3 text-right">Jml</th>
                        <th scope="col" class="px-4 py-3 text-right">Total</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 font-medium">
                                @if (\Illuminate\Support\Facades\Route::has('invoice.show'))
                                    <a href="{{ route('invoice.show', ['invoice' => $order->invoice_number]) }}" class="text-brand-700 hover:underline">{{ $order->invoice_number }}</a>
                                @else
                                    {{ $order->invoice_number }}
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $order->buyer?->nama }}</td>
                            <td class="max-w-[14rem] truncate px-4 py-3 text-gray-700" title="{{ $order->product?->nama_produk }}">{{ $order->product?->nama_produk }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->product?->seller?->nama }}</td>
                            <td class="px-4 py-3 text-right text-gray-700">{{ $order->jumlah }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-900"><x-rupiah :value="$order->total_harga" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$order->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
