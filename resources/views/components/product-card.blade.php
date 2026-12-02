{{-- <x-product-card :product="$product" />
     Butuh: $product->seller, dan (opsional) reviews_avg_rating + reviews_count dari withAvg/withCount --}}
@props(['product'])
<a href="{{ route('catalog.show', $product) }}"
   class="group flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
    <div class="relative">
        <img src="{{ $product->foto_url }}" alt="{{ $product->nama_produk }}" loading="lazy"
             class="aspect-square w-full bg-gray-100 object-cover">
        @if ($product->stok < 1)
            <span class="absolute left-2 top-2 rounded-full bg-gray-900/80 px-2 py-0.5 text-xs text-white">Stok habis</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col space-y-1 p-3">
        <h3 class="line-clamp-2 text-sm font-semibold text-gray-900 group-hover:text-brand-700">{{ $product->nama_produk }}</h3>
        <p class="font-bold text-brand-700"><x-rupiah :value="$product->harga" /></p>
        <p class="truncate text-xs text-gray-500">{{ $product->seller?->nama }}</p>
        <x-rating :value="$product->reviews_avg_rating ?? null" :count="$product->reviews_count ?? null" size="sm" class="mt-auto pt-1" />
    </div>
</a>
