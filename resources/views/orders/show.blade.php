@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' — ShopEase')

@section('content')
    <x-page-header title="Detail Pesanan" :subtitle="'Invoice: ' . $order->invoice_number">
        @if ($order->status !== 'cancelled')
            <x-button :href="route('invoice.show', $order->invoice_number)" variant="secondary" size="sm">
                Lihat Invoice
            </x-button>
        @endif
        <x-button :href="route('orders.index')" variant="secondary" size="sm">
            Kembali
        </x-button>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Kolom Kiri: Timeline Status & Nomor Resi --}}
        <div class="space-y-6">
            <x-card>
                <div class="mb-4 flex items-center justify-between gap-2 border-b border-gray-100 pb-3">
                    <h2 class="text-base font-bold text-gray-900">Status Pengiriman</h2>
                    <x-status-badge :status="$order->status" />
                </div>

                @if ($order->nomor_resi)
                    <div class="mb-5 rounded-xl border border-brand-200 bg-brand-50/60 p-3.5">
                        <p class="text-xs font-medium uppercase tracking-wider text-brand-700">Nomor Resi ({{ strtoupper($order->kurir) }})</p>
                        <p class="mt-1 font-mono text-base font-bold tracking-wider text-gray-900">{{ $order->nomor_resi }}</p>
                    </div>
                @endif

                {{-- Timeline Vertikal --}}
                <ol class="relative ml-2.5 space-y-6 border-l-2 border-gray-200 pl-5">
                    @foreach ($timeline as $step)
                        <li class="relative">
                            <span class="absolute -left-[27px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full {{ $step['done'] ? 'bg-brand-700 ring-4 ring-brand-50' : 'bg-gray-300' }}"></span>
                            <p class="text-sm font-semibold {{ $step['done'] ? 'text-gray-900' : 'text-gray-400' }}">
                                {{ $step['label'] }}
                            </p>
                            @if ($step['at'])
                                <p class="mt-0.5 text-xs text-gray-500">
                                    {{ $step['at']->translatedFormat('d F Y, H:i') }}
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </x-card>

            {{-- Aksi Sesuai Status --}}
            @if ($order->status === 'pending_payment')
                <x-card>
                    <p class="mb-3 text-sm text-gray-600">Segera selesaikan pembayaran agar pesanan dapat diproses penjual.</p>
                    <x-button :href="route('payment.show', $order->invoice_number)" variant="primary" class="w-full">
                        Bayar Sekarang
                    </x-button>
                </x-card>
            @elseif ($order->status === 'shipped')
                <x-card>
                    <p class="mb-3 text-sm text-gray-600">Sudah menerima paket dari kurir? Konfirmasi penerimaan barang di bawah ini.</p>
                    <form method="POST" action="{{ route('orders.confirm', $order) }}"
                          onsubmit="return confirm('Pastikan barang sudah diterima dengan baik.')">
                        @csrf
                        <x-button type="submit" variant="primary" class="w-full">
                            <x-icon name="check" class="h-5 w-5" />
                            <span>Pesanan Diterima</span>
                        </x-button>
                    </form>
                </x-card>
            @endif
        </div>

        {{-- Kolom Kanan: Rincian Pesanan & Ulasan --}}
        <div class="space-y-6 lg:col-span-2">
            <x-card>
                <h2 class="mb-4 border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Rincian Produk & Biaya</h2>

                <div class="flex flex-col gap-4 border-b border-gray-100 pb-4 sm:flex-row sm:items-center">
                    @if ($order->product)
                        <img src="{{ $order->product->foto_url }}" alt="{{ $order->product->nama_produk }}"
                             class="aspect-square h-20 w-20 shrink-0 rounded-xl border border-gray-200 object-cover">
                    @endif
                    <div class="min-w-0 flex-1 space-y-1">
                        <p class="text-base font-semibold text-gray-900">
                            {{ $order->product?->nama_produk ?? 'Produk tidak tersedia' }}
                        </p>
                        <p class="text-xs text-gray-500">Toko: {{ $order->product?->seller?->nama ?? '-' }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $order->jumlah }} × <x-rupiah :value="$order->harga_satuan" />
                        </p>
                    </div>
                </div>

                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Subtotal Produk</dt>
                        <dd class="font-medium text-gray-900"><x-rupiah :value="$order->harga_satuan * $order->jumlah" /></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Ongkos Kirim ({{ strtoupper($order->kurir) }})</dt>
                        <dd class="font-medium text-gray-900"><x-rupiah :value="$order->ongkir" /></dd>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-2.5">
                        <dt class="font-bold text-gray-900">Total Pembayaran</dt>
                        <dd class="text-lg font-extrabold text-brand-700"><x-rupiah :value="$order->total_harga" /></dd>
                    </div>
                </dl>

                <div class="mt-4 border-t border-gray-100 pt-4 text-sm">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Alamat Pengiriman</p>
                    <p class="mt-1 leading-relaxed text-gray-700">{{ $order->alamat_pengiriman }}</p>
                </div>
            </x-card>

            {{-- Ulasan Produk --}}
            @if ($order->status === 'completed')
                <x-card>
                    <h2 class="mb-4 border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Ulasan Produk</h2>

                    @if ($order->review)
                        <div class="space-y-2">
                            <x-rating :value="$order->review->rating" />
                            @if ($order->review->komentar)
                                <p class="text-sm leading-relaxed text-gray-700">{{ $order->review->komentar }}</p>
                            @else
                                <p class="text-xs italic text-gray-400">Tidak ada komentar tambahan.</p>
                            @endif
                            <p class="text-xs text-gray-400">
                                Dikirim pada {{ $order->review->created_at?->translatedFormat('d F Y, H:i') }}
                            </p>
                        </div>
                    @else
                        <form method="POST" action="{{ route('reviews.store', $order) }}" class="space-y-4"
                              x-data="{ rating: {{ (int) old('rating', 5) }}, hover: 0 }">
                            @csrf
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Rating Bintang <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center gap-1.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $i }}" x-model.number="rating" class="sr-only">
                                            <svg
                                                @mouseenter="hover = {{ $i }}"
                                                @mouseleave="hover = 0"
                                                :class="(hover || rating) >= {{ $i }} ? 'text-accent-500' : 'text-gray-300'"
                                                class="h-8 w-8 transition"
                                                viewBox="0 0 24 24" fill="currentColor"
                                            >
                                                <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                                            </svg>
                                        </label>
                                    @endfor
                                    <span class="ml-2 text-sm font-semibold text-gray-700" x-text="rating + ' / 5'"></span>
                                </div>
                                @error('rating')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-textarea
                                name="komentar"
                                label="Komentar Ulasan (Opsional)"
                                rows="3"
                                placeholder="Ceritakan pengalaman Anda menggunakan produk ini…"
                            />

                            <x-button type="submit" variant="primary">Kirim Ulasan</x-button>
                        </form>
                    @endif
                </x-card>
            @endif
        </div>
    </div>
@endsection
