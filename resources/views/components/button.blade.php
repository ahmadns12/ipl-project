{{-- <x-button variant="primary|secondary|accent|danger|ghost" size="sm|md|lg" href="..." type="submit"> --}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button'])
@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';

    $variants = [
        'primary'   => 'bg-brand-700 text-white hover:bg-brand-800',
        'secondary' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
        'accent'    => 'bg-accent-500 text-gray-900 hover:bg-accent-600',
        'danger'    => 'bg-red-600 text-white hover:bg-red-700',
        'ghost'     => 'text-brand-700 hover:bg-brand-50',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
