@extends('layouts.app')

@section('title', 'Masuk — ShopEase')

@php
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';
@endphp

@section('content')
<div class="mx-auto max-w-md py-4 sm:py-10">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Masuk ke ShopEase</h1>
        <p class="mt-2 text-sm text-gray-600">Belum punya akun?
            <a href="{{ $r('register') }}" class="font-semibold text-brand-700 hover:underline">Daftar sekarang</a>
        </p>
    </div>

    <x-card padding="p-6 sm:p-8">
        @if ($errors->has('email'))
            <x-alert type="error" class="mb-5">{{ $errors->first('email') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
            @csrf

            {{-- Pesan error login ditampilkan di alert atas, jadi kolom email tidak menampilkan error lagi --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="nama@email.com"
                       class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-500 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>

            <x-input name="password" type="password" label="Kata sandi" required autocomplete="current-password" />

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                       class="h-4 w-4 rounded border-gray-300 text-brand-700 focus:ring-brand-500">
                Ingat saya
            </label>

            <x-button type="submit" size="lg" class="w-full">Masuk</x-button>
        </form>
    </x-card>
</div>
@endsection
