@extends('layouts.dashboard')

@section('title', 'Tambah Produk — ShopEase')

@section('content')
    <x-page-header title="Tambah Produk" subtitle="Isi informasi lengkap produk yang ingin Anda jual.">
        <x-button :href="route('seller.products.index')" variant="secondary">Kembali</x-button>
    </x-page-header>

    <x-card class="max-w-3xl">
        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <x-input
                name="nama_produk"
                label="Nama Produk"
                placeholder="Contoh: Sepatu Lari Ringan"
                :required="true"
            />

            <x-select name="id_kategori" label="Kategori" :required="true">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('id_kategori') === (string) $category->id)>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </x-select>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-input
                    name="harga"
                    label="Harga"
                    type="number"
                    prefix="Rp"
                    min="100"
                    step="100"
                    placeholder="85000"
                    :required="true"
                />

                <x-input
                    name="stok"
                    label="Stok"
                    type="number"
                    min="0"
                    placeholder="10"
                    :required="true"
                />
            </div>

            <x-textarea
                name="deskripsi"
                label="Deskripsi Produk"
                rows="4"
                placeholder="Jelaskan spesifikasi, bahan, ukuran, atau keunggulan produk Anda…"
            />

            {{-- Upload Foto dengan Pratinjau --}}
            <div x-data="{ previewUrl: null }">
                <label for="foto" class="mb-1.5 block text-sm font-medium text-gray-700">Foto Produk</label>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    <div class="aspect-square h-32 w-32 shrink-0 overflow-hidden rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Pratinjau foto produk" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!previewUrl">
                            <div class="flex h-full w-full flex-col items-center justify-center p-2 text-center text-gray-400">
                                <x-icon name="shopping-bag" class="h-7 w-7" />
                                <span class="mt-1 text-xs">Pratinjau</span>
                            </div>
                        </template>
                    </div>

                    <div class="flex-1">
                        <input
                            id="foto"
                            name="foto"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @change="const file = $event.target.files[0]; if (file) { previewUrl = URL.createObjectURL(file); } else { previewUrl = null; }"
                            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500"
                        >
                        <p class="mt-1.5 text-xs text-gray-500">Format yang didukung: JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                        @error('foto')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">
                <x-button :href="route('seller.products.index')" variant="secondary">Batal</x-button>
                <x-button type="submit" variant="primary">Simpan</x-button>
            </div>
        </form>
    </x-card>
@endsection
