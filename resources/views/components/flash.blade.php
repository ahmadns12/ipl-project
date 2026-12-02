{{-- Menampilkan session('success') dan session('error'). Sudah dipasang di layouts/app, jangan ditulis ulang per halaman. --}}
@php
    $flashes = [
        'success' => ['wrap' => 'border-green-200 bg-green-50 text-green-800', 'icon' => 'check'],
        'error'   => ['wrap' => 'border-red-200 bg-red-50 text-red-800', 'icon' => 'exclamation-circle'],
    ];
@endphp

@foreach ($flashes as $key => $style)
    @if (session($key))
        <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8" x-data="{ show: true }" x-show="show" x-cloak>
            <div class="flex items-start gap-3 rounded-lg border px-4 py-3 text-sm {{ $style['wrap'] }}" role="alert">
                <x-icon :name="$style['icon']" class="mt-0.5 h-5 w-5 shrink-0" />
                <p class="flex-1">{{ session($key) }}</p>
                <button type="button" class="shrink-0 rounded p-0.5 hover:bg-black/5" @click="show = false" aria-label="Tutup pesan">
                    <x-icon name="x-mark" class="h-4 w-4" />
                </button>
            </div>
        </div>
    @endif
@endforeach
