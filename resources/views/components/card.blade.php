{{-- <x-card> isi </x-card>   |   <x-card padding="p-0"> untuk kartu tanpa padding --}}
@props(['padding' => 'p-5'])
<div {{ $attributes->merge(['class' => 'rounded-xl border border-gray-200 bg-white shadow-sm ' . $padding]) }}>
    {{ $slot }}
</div>
