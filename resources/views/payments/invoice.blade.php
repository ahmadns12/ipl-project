@extends('layouts.app')

@section('title', 'Invoice ' . $invoice . ' — ShopEase')

@push('head')
    <style>
        @media print {
            header, footer { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
@endpush

@section('content')
    <div class="mx-auto max-w-4xl">
        {{-- Tombol Aksi (Tersembunyi saat Print) --}}
        <div class="mb-5 flex items-center justify-between gap-3 print:hidden">
            <a href="{{ url()->previous() }}" class="text-sm font-medium text-brand-700 hover:underline">
                ← Kembali
            </a>
            <x-button type="button" onclick="window.print()" variant="primary">
                Cetak Invoice
            </x-button>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 print:border-0 print:p-0 print:shadow-none">
            {{-- Kop Invoice --}}
            <div class="flex flex-col justify-between gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-start">
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-brand-700">
                        Shop<span class="text-accent-500">Ease</span>
                        <span class="ml-2 text-lg font-semibold text-gray-700">— Invoice</span>
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Bukti Transaksi Digital Resmi</p>
                </div>

                <div class="text-left sm:text-right">
                    <p class="font-mono text-sm font-bold text-gray-900">{{ $invoice }}</p>
                    <p class="mt-1 text-xs text-gray-500">
                        Tanggal: {{ $orders->first()->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                    </p>
                    <div class="mt-2">
                        <x-status-badge :status="$orders->first()->status" />
                    </div>
                </div>
            </div>

            {{-- Info Pembeli & Alamat --}}
            <div class="grid grid-cols-1 gap-6 border-b border-gray-200 py-5 text-sm sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pembeli</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $buyer->nama }}</p>
                    <p class="text-gray-600">{{ $buyer->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Alamat Pengiriman</p>
                    <p class="mt-1 leading-relaxed text-gray-700">{{ $orders->first()->alamat_pengiriman }}</p>
                    <p class="mt-1 text-xs text-gray-500">Kurir: <span class="font-semibold uppercase">{{ $orders->first()->kurir }}</span></p>
                </div>
            </div>

            {{-- Tabel Item --}}
            <div class="overflow-x-auto py-5">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Produk</th>
                            <th class="px-4 py-3 text-right font-semibold">Qty</th>
                            <th class="px-4 py-3 text-right font-semibold">Harga</th>
                            <th class="px-4 py-3 text-right font-semibold">Ongkir</th>
                            <th class="px-4 py-3 text-right font-semibold">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-gray-900">{{ $order->product?->nama_produk ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">Toko: {{ $order->product?->seller?->nama ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3 text-right text-gray-700">{{ $order->jumlah }}</td>
                                <td class="px-4 py-3 text-right text-gray-700"><x-rupiah :value="$order->harga_satuan" /></td>
                                <td class="px-4 py-3 text-right text-gray-700"><x-rupiah :value="$order->ongkir" /></td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900"><x-rupiah :value="$order->total_harga" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-gray-200 bg-gray-50">
                            <td colspan="4" class="px-4 py-3 text-right text-sm font-bold text-gray-900">Total Pembayaran</td>
                            <td class="px-4 py-3 text-right text-base font-extrabold text-brand-700">
                                <x-rupiah :value="$total" />
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($orders->first()->paid_at)
                <p class="border-t border-gray-100 pt-4 text-xs text-gray-500">
                    Dibayar pada: {{ $orders->first()->paid_at->translatedFormat('d F Y, H:i') }}
                </p>
            @endif
        </div>
    </div>
@endsection
