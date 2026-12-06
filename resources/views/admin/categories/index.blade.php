@extends('layouts.dashboard')

@section('title', 'Kategori — Admin ShopEase')

@section('content')
<x-page-header title="Kategori Produk" subtitle="Kelola kategori yang tampil di katalog." />

{{-- Error validasi (tambah/ubah memakai field yang sama: nama_kategori) --}}
@if ($errors->any())
    <x-alert type="error" class="mb-5">{{ $errors->first() }}</x-alert>
@endif

<x-card class="mb-6">
    <h2 class="text-base font-semibold text-gray-900">Tambah kategori</h2>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-3 flex flex-col gap-3 sm:flex-row">
        @csrf
        <div class="flex-1">
            <label for="nama_kategori_baru" class="sr-only">Nama kategori</label>
            <input id="nama_kategori_baru" name="nama_kategori" type="text" required maxlength="100" placeholder="Nama kategori baru"
                   class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-500 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
        </div>
        <x-button type="submit"><x-icon name="plus" class="h-4 w-4" /> Tambah</x-button>
    </form>
</x-card>

@if ($categories->isEmpty())
    <x-empty-state title="Belum ada kategori" text="Tambahkan kategori pertama lewat formulir di atas." icon="tag" />
@else
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3">Nama kategori</th>
                        <th scope="col" class="px-4 py-3 text-right">Produk</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($categories as $category)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3 align-middle">
                                <span x-show="!editing" class="font-medium text-gray-900">{{ $category->nama_kategori }}</span>
                                <form x-show="editing" x-cloak id="edit-{{ $category->id }}" method="POST"
                                      action="{{ route('admin.categories.update', $category) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <label for="nama-{{ $category->id }}" class="sr-only">Nama kategori</label>
                                    <input id="nama-{{ $category->id }}" name="nama_kategori" type="text" required maxlength="100"
                                           value="{{ $category->nama_kategori }}"
                                           class="block w-full max-w-xs rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right align-middle text-gray-700">{{ $category->products_count }}</td>
                            <td class="px-4 py-3 align-middle">
                                <div class="flex items-center justify-end gap-2">
                                    <template x-if="!editing">
                                        <div class="flex items-center gap-2">
                                            <x-button variant="secondary" size="sm" @click="editing = true" aria-label="Ubah {{ $category->nama_kategori }}">
                                                <x-icon name="pencil" class="h-4 w-4" /> Ubah
                                            </x-button>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                                  onsubmit="return confirm('Hapus kategori &quot;{{ e($category->nama_kategori) }}&quot;?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-button type="submit" variant="danger" size="sm" aria-label="Hapus {{ $category->nama_kategori }}">
                                                    <x-icon name="trash" class="h-4 w-4" /> Hapus
                                                </x-button>
                                            </form>
                                        </div>
                                    </template>
                                    <template x-if="editing">
                                        <div class="flex items-center gap-2">
                                            <x-button type="submit" size="sm" form="edit-{{ $category->id }}">Simpan</x-button>
                                            <x-button variant="secondary" size="sm" @click="editing = false">Batal</x-button>
                                        </div>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $categories->links() }}</div>
@endif
@endsection
