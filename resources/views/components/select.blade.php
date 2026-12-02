@props([
    'name',
    'label' => null,
    'required' => false,
    'help' => null,
    'id' => null,
])
@php
    $selectId = $id ?? $name;
    $hasError = $errors->has($name);
    $classes = 'block w-full rounded-lg border px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-0 '
        . ($hasError ? 'border-red-400 bg-red-50/40 focus:border-red-500' : 'border-gray-300 bg-white focus:border-brand-500');
@endphp

<div>
    @if ($label)
        <label for="{{ $selectId }}" class="mb-1.5 block text-sm font-medium text-gray-700">
            {{ $label }}
            @if ($required)
                <span class="text-red-500" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </select>

    @if ($help && ! $hasError)
        <p class="mt-1.5 text-xs text-gray-500">{{ $help }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
