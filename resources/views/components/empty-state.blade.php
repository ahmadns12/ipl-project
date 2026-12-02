{{-- <x-empty-state title="Belum ada pesanan" text="..." icon="shopping-bag"> <x-button ...>Aksi</x-button> </x-empty-state> --}}
@props(['title', 'text' => null, 'icon' => 'shopping-bag'])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center']) }}>
    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-50 text-brand-700">
        <x-icon :name="$icon" class="h-7 w-7" />
    </div>
    <h3 class="mt-4 text-base font-semibold text-gray-900">{{ $title }}</h3>
    @if ($text)
        <p class="mt-1 max-w-sm text-sm text-gray-600">{{ $text }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
