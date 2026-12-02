@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => '',
    'required' => false,
    'help' => null,
    'prefix' => null,
    'id' => null,
])
@php
    $inputId = $id ?? $name;
    $hasError = $errors->has($name);
    $inputClasses = 'block w-full rounded-lg border text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-0 '
        . ($hasError ? 'border-red-400 bg-red-50/40 focus:border-red-500 ' : 'border-gray-300 bg-white focus:border-brand-500 ')
        . ($prefix ? 'pl-11 pr-3 py-2.5' : 'px-3 py-2.5');
@endphp

<div>
    @if ($label)
        <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-medium text-gray-700">
            {{ $label }}
            @if ($required)
                <span class="text-red-500" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if ($prefix)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-gray-500">
                {{ $prefix }}
            </span>
        @endif
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            @if ($required) required @endif
            {{ $attributes->merge(['class' => $inputClasses]) }}
        >
    </div>

    @if ($help && ! $hasError)
        <p class="mt-1.5 text-xs text-gray-500">{{ $help }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
