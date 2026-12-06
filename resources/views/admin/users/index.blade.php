@extends('layouts.dashboard')

@section('title', 'Pengguna — Admin ShopEase')

@php
    $roleLabels = ['admin' => 'Admin', 'seller' => 'Penjual', 'buyer' => 'Pembeli'];
    $roleColors = ['admin' => 'bg-purple-100 text-purple-800', 'seller' => 'bg-brand-100 text-brand-800', 'buyer' => 'bg-gray-100 text-gray-700'];
@endphp

@section('content')
<x-page-header title="Kelola Pengguna" subtitle="Cari pengguna dan aktifkan atau nonaktifkan akunnya." />

<x-card class="mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 sm:grid-cols-[1fr_12rem_auto] sm:items-end">
        <x-input name="q" label="Cari" :value="request('q')" placeholder="Nama atau email" :toggle="false" />
        <x-select name="peran" label="Peran">
            <option value="">Semua peran</option>
            @foreach ($roleLabels as $val => $label)
                <option value="{{ $val }}" @selected(request('peran') === $val)>{{ $label }}</option>
            @endforeach
        </x-select>
        <div class="flex gap-2">
            <x-button type="submit"><x-icon name="magnifying-glass" class="h-4 w-4" /> Cari</x-button>
            @if (request()->filled('q') || request()->filled('peran'))
                <x-button :href="route('admin.users.index')" variant="secondary">Reset</x-button>
            @endif
        </div>
    </form>
</x-card>

@if ($users->isEmpty())
    <x-empty-state title="Pengguna tidak ditemukan" text="Coba ubah kata kunci atau filter peran." icon="users" />
@else
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3">Pengguna</th>
                        <th scope="col" class="px-4 py-3">Peran</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Terdaftar</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($users as $user)
                        @php
                            $roleKey = $user->peran?->value ?? (string) $user->peran;
                            $isSelf  = auth()->id() === $user->id;
                        @endphp
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900">{{ $user->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleColors[$roleKey] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $roleLabels[$roleKey] ?? $roleKey }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if ($user->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800">Nonaktif</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                @if ($isSelf)
                                    <span class="text-xs text-gray-500">Akun Anda</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                          onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ e($user->nama) }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit" size="sm" :variant="$user->is_active ? 'danger' : 'primary'">
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </x-button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-4">{{ $users->links() }}</div>
@endif
@endsection
