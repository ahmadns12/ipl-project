@extends('layouts.app')

@section('title', 'Daftar — ShopEase')

@php
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';
    $peran = old('peran', 'buyer');
@endphp

@section('content')
<div class="mx-auto max-w-xl py-4 sm:py-10">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Buat akun ShopEase</h1>
        <p class="mt-2 text-sm text-gray-600">Sudah punya akun?
            <a href="{{ $r('login') }}" class="font-semibold text-brand-700 hover:underline">Masuk</a>
        </p>
    </div>

    <x-card padding="p-6 sm:p-8">
        <form method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
            @csrf

            {{-- Pilihan peran --}}
            <fieldset>
                <legend class="text-sm font-medium text-gray-700">Daftar sebagai <span class="text-red-600" aria-hidden="true">*</span></legend>
                <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ([['buyer', 'Pembeli', 'Belanja produk dan lacak pesanan.', 'shopping-cart'], ['seller', 'Penjual', 'Jual produk dan kelola pesanan masuk.', 'cube']] as [$val, $title, $desc, $ico])
                        <label class="block cursor-pointer">
                            <input type="radio" name="peran" value="{{ $val }}" class="peer sr-only" @checked($peran === $val)>
                            <span class="flex h-full items-start gap-3 rounded-xl border border-gray-300 bg-white p-4 transition hover:bg-gray-50 peer-checked:border-brand-700 peer-checked:bg-brand-50 peer-checked:ring-2 peer-checked:ring-brand-700 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500">
                                <x-icon :name="$ico" class="mt-0.5 h-6 w-6 shrink-0 text-brand-700" />
                                <span>
                                    <span class="block text-sm font-semibold text-gray-900">{{ $title }}</span>
                                    <span class="mt-0.5 block text-xs text-gray-600">{{ $desc }}</span>
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('peran')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </fieldset>

            <x-input name="nama" label="Nama lengkap" required autocomplete="name" />
            <x-input name="email" type="email" label="Email" required autocomplete="email" placeholder="nama@email.com" />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="password" type="password" label="Kata sandi" required autocomplete="new-password" help="Minimal 8 karakter." />
                <x-input name="password_confirmation" type="password" label="Ulangi kata sandi" required autocomplete="new-password" />
            </div>

            <x-input name="nomor_telepon" type="tel" label="Nomor telepon" autocomplete="tel" placeholder="08xxxxxxxxxx" help="Opsional." />
            <x-textarea name="alamat" label="Alamat" rows="3" autocomplete="street-address" help="Opsional. Dipakai sebagai alamat pengiriman." />

            <x-button type="submit" size="lg" class="w-full">Daftar</x-button>
        </form>
    </x-card>
</div>
@endsection
