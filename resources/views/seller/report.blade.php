@extends('layouts.dashboard')

@section('title', 'Laporan Penjualan — ShopEase')

@section('content')
    <x-page-header title="Laporan Penjualan" subtitle="Rekapitulasi jumlah barang terjual dan omzet toko dari pesanan yang telah dibayar." />

    {{-- Filter Tanggal --}}
    <x-card class="mb-6">
        <form method="GET" action="{{ route('seller.report') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:items-end">
            <x-input
                name="from"
                label="Dari Tanggal"
                type="date"
                :value="request('from')"
            />
            <x-input
                name="to"
                label="Sampai Tanggal"
                type="date"
                :value="request('to')"
            />
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="primary">Terapkan Filter</x-button>
                @if (request('from') || request('to'))
                    <x-button :href="route('seller.report')" variant="secondary">Reset</x-button>
                @endif
            </div>
        </form>
    </x-card>

    {{-- Kartu Ringkasan --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <x-card>
            <p class="text-sm font-medium text-gray-500">Total Produk Terjual</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">
                {{ number_format((int) $totalTerjual, 0, ',', '.') }}
                <span class="text-base font-medium text-gray-500">unit</span>
            </p>
        </x-card>
        <x-card>
            <p class="text-sm font-medium text-gray-500">Total Omzet Penjualan</p>
            <p class="mt-2 text-3xl font-extrabold text-brand-700">
                <x-rupiah :value="$totalOmzet" />
            </p>
        </x-card>
    </div>

    {{-- Tabel Rekap Per Produk --}}
    @if ($rekap->isEmpty())
        <x-empty-state
            title="Belum ada penjualan pada periode ini"
            text="Transaksi yang sudah lunas akan otomatis tercatat dalam laporan penjualan toko Anda."
            icon="squares-2x2"
        />
    @else
        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Nama Produk</th>
                            <th class="px-5 py-3.5 text-right font-semibold">Jumlah Terjual</th>
                            <th class="px-5 py-3.5 text-right font-semibold">Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($rekap as $item)
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-3.5 font-semibold text-gray-900">{{ $item->nama_produk }}</td>
                                <td class="px-5 py-3.5 text-right text-gray-700">{{ number_format((int) $item->terjual, 0, ',', '.') }} unit</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-brand-700">
                                    <x-rupiah :value="$item->omzet" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
@endsection
