@extends('layouts.app')

@section('title', 'Profil Saya — ShopEase')

@php
    $roleKey    = $user->peran?->value ?? (string) $user->peran;
    $roleLabels = ['admin' => 'Admin', 'seller' => 'Penjual', 'buyer' => 'Pembeli'];
@endphp

@section('content')
<div class="mx-auto max-w-2xl">
    <x-page-header title="Profil Saya" subtitle="Kelola data akun dan kata sandi Anda." />

    {{-- Ringkasan akun --}}
    <x-card class="mb-6">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                <x-icon name="user-circle" class="h-8 w-8" />
            </div>
            <div class="min-w-0">
                <p class="truncate text-base font-semibold text-gray-900">{{ $user->nama }}</p>
                <p class="truncate text-sm text-gray-600">{{ $user->email }}</p>
            </div>
            <span class="ml-auto inline-flex rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700">{{ $roleLabels[$roleKey] ?? $roleKey }}</span>
        </div>

        @if ($roleKey === 'seller')
            <div class="mt-4 flex items-center justify-between rounded-lg bg-gray-50 px-4 py-3">
                <span class="text-sm text-gray-600">Saldo penjualan</span>
                <span class="text-lg font-bold text-brand-700"><x-rupiah :value="$user->saldo" /></span>
            </div>
        @endif
    </x-card>

    {{-- Data profil --}}
    <x-card class="mb-6">
        <h2 class="text-base font-semibold text-gray-900">Data Profil</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-5" novalidate>
            @csrf
            @method('PUT')

            <x-input name="nama" label="Nama lengkap" :value="$user->nama" required autocomplete="name" />
            <x-input name="email" type="email" label="Email" :value="$user->email" required autocomplete="email" />
            <x-input name="nomor_telepon" type="tel" label="Nomor telepon" :value="$user->nomor_telepon" autocomplete="tel" placeholder="08xxxxxxxxxx" />
            <x-textarea name="alamat" label="Alamat Pengiriman" :value="$user->alamat" rows="3" autocomplete="street-address" />

            <div class="flex justify-end">
                <x-button type="submit">Simpan perubahan</x-button>
            </div>
        </form>
    </x-card>

    {{-- Ubah kata sandi --}}
    <x-card>
        <h2 class="text-base font-semibold text-gray-900">Ubah Kata Sandi</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-5" novalidate>
            @csrf
            @method('PUT')

            <x-input name="current_password" type="password" label="Kata sandi saat ini" required autocomplete="current-password" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="password" type="password" label="Kata sandi baru" required autocomplete="new-password" help="Minimal 8 karakter." />
                <x-input name="password_confirmation" type="password" label="Ulangi kata sandi baru" required autocomplete="new-password" />
            </div>

            <div class="flex justify-end">
                <x-button type="submit">Ubah kata sandi</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
