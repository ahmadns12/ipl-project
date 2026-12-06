@extends('layouts.app')

@section('title', 'Invoice ' . $invoice . ' — ShopEase')

@php
    $first    = $orders->first();
    $paidAt   = $orders->pluck('paid_at')->filter()->max();
    $subtotal = $orders->sum(fn ($o) => $o->harga_satuan * $o->jumlah);
    $ongkir   = $orders->sum('ongkir');
    $statuses = $orders->pluck('status')->unique();
    // Satu invoice bisa berisi order dengan status beragam; tampilkan status tunggal bila seragam
    $headStatus = $statuses->count() === 1 ? $statuses->first() : null;
@endphp

@section('content')
<div class="mx-auto max-w-3xl">
    {{-- Bilah aksi (tidak ikut tercetak) --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2 print:hidden">
        <x-button :href="url()->previous()" variant="secondary" size="sm">
            <x-icon name="arrow-right" class="h-4 w-4 rotate-180" /> Kembali
        </x-button>
        <x-button variant="primary" size="sm" onclick="window.print()">
            <x-icon name="document-text" class="h-4 w-4" /> Cetak invoice
        </x-button>
    </div>

    <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-10 print:rounded-none print:border-0 print:p-0 print:shadow-none">
        {{-- Kop --}}
        <header class="flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-2xl font-extrabold tracking-tight text-brand-700">Shop<span class="text-accent-600">Ease</span></p>
                <p class="mt-1 text-sm text-gray-600">Invoice Digital</p>
            </div>
            <div class="sm:text-right">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Nomor invoice</p>
                <p class="font-mono text-lg font-bold text-gray-900">{{ $invoice }}</p>
                <p class="mt-1 text-sm text-gray-600">Dibuat {{ $first->created_at?->format('d M Y, H:i') }}</p>
                @if ($headStatus)
                    <x-status-badge :status="$headStatus" class="mt-2" />
                @endif
            </div>
        </header>

        {{-- Pembeli & pengiriman --}}
        <section class="grid gap-6 border-b border-gray-200 py-6 sm:grid-cols-2">
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">Pembeli</h2>
                <p class="mt-1 font-semibold text-gray-900">{{ $buyer->nama }}</p>
                <p class="text-sm text-gray-600">{{ $buyer->email }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">Dikirim ke</h2>
                <p class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $first->alamat_pengiriman }}</p>
                <p class="mt-1 text-sm text-gray-600">Kurir: <span class="font-medium uppercase text-gray-900">{{ $first->kurir }}</span></p>
            </div>
        </section>

        {{-- Tabel item --}}
        <section class="py-6">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-gray-200 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th scope="col" class="py-2 pr-3">Produk</th>
                            <th scope="col" class="px-3 py-2 text-right">Qty</th>
                            <th scope="col" class="px-3 py-2 text-right">Harga</th>
                            <th scope="col" class="px-3 py-2 text-right">Ongkir</th>
                            <th scope="col" class="py-2 pl-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="py-3 pr-3">
                                    <p class="font-medium text-gray-900">{{ $order->product?->nama_produk }}</p>
                                    <p class="text-xs text-gray-500">Toko: {{ $order->product?->seller?->nama }}</p>
                                    @if (! $headStatus)
                                        <x-status-badge :status="$order->status" class="mt-1 print:border print:border-gray-300" />
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-right text-gray-700">{{ $order->jumlah }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-right text-gray-700"><x-rupiah :value="$order->harga_satuan" /></td>
                                <td class="whitespace-nowrap px-3 py-3 text-right text-gray-700"><x-rupiah :value="$order->ongkir" /></td>
                                <td class="whitespace-nowrap py-3 pl-3 text-right font-semibold text-gray-900"><x-rupiah :value="$order->total_harga" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Rincian total --}}
            <dl class="ml-auto mt-4 w-full max-w-xs space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <dt>Subtotal produk</dt>
                    <dd><x-rupiah :value="$subtotal" /></dd>
                </div>
                <div class="flex justify-between text-gray-600">
                    <dt>Ongkos kirim</dt>
                    <dd><x-rupiah :value="$ongkir" /></dd>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold text-gray-900">
                    <dt>Total</dt>
                    <dd><x-rupiah :value="$total" /></dd>
                </div>
            </dl>
        </section>

        {{-- Status pembayaran --}}
        <footer class="flex flex-col gap-1 border-t border-gray-200 pt-6 text-sm text-gray-600">
            @if ($paidAt)
                <p>Pembayaran diterima pada <span class="font-medium text-gray-900">{{ \Illuminate\Support\Carbon::parse($paidAt)->format('d M Y, H:i') }}</span>.</p>
            @else
                <p>Pembayaran belum diterima.</p>
            @endif
            <p class="mt-2 text-xs text-gray-500">Dokumen ini dibuat otomatis oleh sistem ShopEase dan sah tanpa tanda tangan.</p>
        </footer>
    </article>
</div>
@endsection
