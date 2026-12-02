<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — ShopEase')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
@php
    $r = fn (string $name, array $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';
    $user = auth()->user();
    $role = $user?->peran?->value;
    $sellerNewOrders = (int) ($sellerNewOrders ?? 0);

    $navBase   = 'flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition';
    $navIdle   = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900';
    $navActive = 'bg-brand-50 text-brand-700 font-semibold';
@endphp
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Backdrop mobile --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden" aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-gray-200 bg-white transition-transform duration-200 lg:static lg:z-auto">
            {{-- Header Sidebar --}}
            <div class="flex h-16 items-center justify-between border-b border-gray-200 px-5">
                <a href="{{ $r('home') }}" class="text-xl font-extrabold tracking-tight text-brand-700">
                    Shop<span class="text-accent-500">Ease</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 lg:hidden" aria-label="Tutup menu">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            {{-- Info Toko / Peran --}}
            @if ($user)
                <div class="border-b border-gray-100 px-5 py-4">
                    <p class="truncate text-sm font-semibold text-gray-900">{{ $user->nama }}</p>
                    <span class="mt-1 inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700">
                        {{ $role === 'seller' ? 'Penjual (Seller)' : ($role === 'admin' ? 'Administrator' : 'Pengguna') }}
                    </span>
                </div>
            @endif

            {{-- Navigasi Menu --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi dashboard">
                @if ($role === 'seller')
                    <a href="{{ $r('seller.products.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('seller.products.*') ? $navActive : $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="shopping-bag" class="h-5 w-5 shrink-0" />
                            <span>Produk Saya</span>
                        </span>
                    </a>
                    <a href="{{ $r('seller.orders.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('seller.orders.*') ? $navActive : $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="truck" class="h-5 w-5 shrink-0" />
                            <span>Pesanan Masuk</span>
                        </span>
                        @if ($sellerNewOrders > 0)
                            <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1.5 text-xs font-bold text-gray-900">
                                {{ $sellerNewOrders }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ $r('seller.report') }}"
                       class="{{ $navBase }} {{ request()->routeIs('seller.report') ? $navActive : $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="squares-2x2" class="h-5 w-5 shrink-0" />
                            <span>Laporan Penjualan</span>
                        </span>
                    </a>
                @elseif ($role === 'admin')
                    <a href="{{ $r('admin.transactions.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.transactions.*') ? $navActive : $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="credit-card" class="h-5 w-5 shrink-0" />
                            <span>Transaksi</span>
                        </span>
                    </a>
                    <a href="{{ $r('admin.categories.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.categories.*') ? $navActive : $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="tag" class="h-5 w-5 shrink-0" />
                            <span>Kategori</span>
                        </span>
                    </a>
                    <a href="{{ $r('admin.users.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="user-circle" class="h-5 w-5 shrink-0" />
                            <span>Pengguna</span>
                        </span>
                    </a>
                @endif
            </nav>

            {{-- Footer Sidebar --}}
            <div class="space-y-1 border-t border-gray-200 px-3 py-4">
                <a href="{{ $r('catalog.index') }}" class="{{ $navBase }} {{ $navIdle }}">
                    <span class="flex items-center gap-3">
                        <x-icon name="home" class="h-5 w-5 shrink-0" />
                        <span>Lihat Toko</span>
                    </span>
                </a>
                <a href="{{ $r('profile.edit') }}" class="{{ $navBase }} {{ request()->routeIs('profile.*') ? $navActive : $navIdle }}">
                    <span class="flex items-center gap-3">
                        <x-icon name="user-circle" class="h-5 w-5 shrink-0" />
                        <span>Profil Akun</span>
                    </span>
                </a>
                <form method="POST" action="{{ $r('logout') }}">
                    @csrf
                    <button type="submit" class="w-full {{ $navBase }} text-left {{ $navIdle }}">
                        <span class="flex items-center gap-3">
                            <x-icon name="arrow-right" class="h-5 w-5 shrink-0" />
                            <span>Keluar</span>
                        </span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Kanan --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar Mobile --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 lg:hidden">
                <button type="button" @click="sidebarOpen = true"
                        class="inline-flex items-center gap-2 rounded-lg p-2 text-gray-600 hover:bg-gray-100"
                        aria-label="Buka menu dashboard">
                    <x-icon name="bars-3" class="h-6 w-6" />
                    <span class="text-sm font-semibold text-gray-900">Menu</span>
                </button>
                <a href="{{ $r('home') }}" class="text-lg font-extrabold tracking-tight text-brand-700">
                    Shop<span class="text-accent-500">Ease</span>
                </a>
                <div class="w-16"></div>
            </header>

            <x-flash />

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
