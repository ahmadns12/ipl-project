@props(['type' => 'info'])
@php
    $styles = [
        'success' => ['wrap' => 'border-green-200 bg-green-50 text-green-800', 'icon' => 'check'],
        'error'   => ['wrap' => 'border-red-200 bg-red-50 text-red-800', 'icon' => 'exclamation-circle'],
        'warning' => ['wrap' => 'border-amber-200 bg-amber-50 text-amber-800', 'icon' => 'exclamation-circle'],
        'info'    => ['wrap' => 'border-blue-200 bg-blue-50 text-blue-800', 'icon' => 'exclamation-circle'],
    ];
    $style = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-lg border px-4 py-3 text-sm ' . $style['wrap']]) }} role="alert">
    <x-icon :name="$style['icon']" class="mt-0.5 h-5 w-5 shrink-0" />
    <div class="flex-1">{{ $slot }}</div>
</div>
