{{-- <x-rating :value="$product->reviews_avg_rating" :count="$product->reviews_count" size="sm|md|lg" />
     value null → "Belum ada ulasan" --}}
@props(['value' => null, 'count' => null, 'size' => 'md'])
@php
    $sizes  = ['sm' => 'h-3.5 w-3.5', 'md' => 'h-5 w-5', 'lg' => 'h-6 w-6'];
    $star   = $sizes[$size] ?? $sizes['md'];
    $has    = ! is_null($value);
    $filled = $has ? (int) round((float) $value) : 0;
@endphp
<div {{ $attributes->merge(['class' => 'flex items-center gap-1']) }}>
    @if ($has)
        <div class="flex" role="img" aria-label="Rating {{ number_format((float) $value, 1) }} dari 5">
            @for ($i = 1; $i <= 5; $i++)
                <svg class="{{ $star }} {{ $i <= $filled ? 'text-accent-500' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.191l4.064 2.485c.714.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" />
                </svg>
            @endfor
        </div>
        <span class="text-xs font-medium text-gray-600">{{ number_format((float) $value, 1) }}</span>
        @if (! is_null($count))
            <span class="text-xs text-gray-500">({{ $count }})</span>
        @endif
    @else
        <span class="text-xs text-gray-500">Belum ada ulasan</span>
    @endif
</div>
