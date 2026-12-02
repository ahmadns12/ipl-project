@php
    // Route modul lain bisa saja belum di-merge → fallback '#' agar halaman tidak error saat pengembangan paralel.
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';

    $user = auth()->user();
    $role = $user?->peran?->value;

    // Disuplai View Composer dari backend (Anggota C & D). Sebelum jadi → 0.
    $cartCount       = (int) ($cartCount ?? 0);
    $sellerNewOrders = (int) ($sellerNewOrders ?? 0);

    $link   = 'rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-brand-50 hover:text-brand-700';
    $idle   = 'text-gray-600';
    $active = 'bg-brand-50 text-brand-700';
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center gap-4">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="shrink-0 text-xl font-extrabold tracking-tight text-brand-700">
                Shop<span class="text-accent-500">Ease</span>
            </a>

            {{-- Pencarian (desktop) --}}
            <form method="GET" action="{{ route('catalog.index') }}" class="hidden max-w-xl flex-1 md:block" role="search">
                <label for="nav-search" class="sr-only">Cari produk</label>
                <div class="relative">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                    <input id="nav-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk…"
                           class="w-full rounded-lg border border-gray-300 bg-gray-50 py-2 pl-10 pr-3 text-sm placeholder:text-gray-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
            </form>

            {{-- Menu (desktop) --}}
            <nav class="ml-auto hidden items-center gap-1 md:flex" aria-label="Menu utama">
                <a href="{{ route('catalog.index') }}" class="{{ $link }} {{ request()->routeIs('catalog.*') ? $active : $idle }}">Katalog</a>

                @guest
                    <a href="{{ $r('login') }}" class="{{ $link }} {{ $idle }}">Masuk</a>
                    <x-button size="sm" :href="$r('register')">Daftar</x-button>
                @endguest

                @auth
                    @if ($role === 'buyer')
                        <a href="{{ $r('cart.index') }}" class="relative {{ $link }} {{ request()->routeIs('cart.*') ? $active : $idle }}" aria-label="Keranjang, {{ $cartCount }} item">
                            <x-icon name="shopping-cart" class="h-5 w-5" />
                            @if ($cartCount > 0)
                                <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-gray-900">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="{{ $r('orders.index') }}" class="{{ $link }} {{ request()->routeIs('orders.*') ? $active : $idle }}">Pesanan</a>
                    @elseif ($role === 'seller')
                        <a href="{{ $r('seller.products.index') }}" class="{{ $link }} {{ $idle }} inline-flex items-center gap-2">
                            Dashboard Toko
                            @if ($sellerNewOrders > 0)
                                <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-gray-900">{{ $sellerNewOrders }}</span>
                            @endif
                        </a>
                    @elseif ($role === 'admin')
                        <a href="{{ $r('admin.dashboard') }}" class="{{ $link }} {{ $idle }}">Dashboard Admin</a>
                    @endif

                    {{-- Dropdown akun --}}
                    <div class="relative ml-1" x-data="{ menu: false }" @keydown.escape.window="menu = false">
                        <button type="button" @click="menu = !menu" :aria-expanded="menu"
                                class="flex items-center gap-1.5 rounded-lg px-2 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                            <x-icon name="user-circle" class="h-6 w-6 text-brand-700" />
                            <span class="max-w-[8rem] truncate">{{ \Illuminate\Support\Str::before($user->nama, ' ') }}</span>
                            <x-icon name="chevron-down" class="h-4 w-4 text-gray-500" />
                        </button>
                        <div x-show="menu" x-cloak x-transition.origin.top.right @click.outside="menu = false"
                             class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-lg">
                            <div class="border-b border-gray-100 px-4 py-2">
                                <p class="truncate text-sm font-semibold text-gray-900">{{ $user->nama }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                            <a href="{{ $r('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700">Profil</a>
                            <form method="POST" action="{{ $r('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-700">Keluar</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </nav>

            {{-- Tombol hamburger (mobile) --}}
            <button type="button" class="ml-auto rounded-lg p-2 text-gray-600 hover:bg-gray-100 md:hidden"
                    @click="open = !open" :aria-expanded="open" aria-label="Buka menu">
                <x-icon name="bars-3" class="h-6 w-6" x-show="!open" />
                <x-icon name="x-mark" class="h-6 w-6" x-show="open" x-cloak />
            </button>
        </div>

        {{-- Pencarian (mobile) --}}
        <form method="GET" action="{{ route('catalog.index') }}" class="pb-3 md:hidden" role="search">
            <label for="nav-search-m" class="sr-only">Cari produk</label>
            <div class="relative">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                <input id="nav-search-m" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk…"
                       class="w-full rounded-lg border border-gray-300 bg-gray-50 py-2 pl-10 pr-3 text-sm placeholder:text-gray-500 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
        </form>
    </div>

    {{-- Menu (mobile) --}}
    <div x-show="open" x-cloak x-transition class="border-t border-gray-200 bg-white md:hidden">
        <nav class="mx-auto max-w-7xl space-y-1 px-4 py-3 sm:px-6" aria-label="Menu mobile">
            <a href="{{ route('catalog.index') }}" class="block {{ $link }} {{ request()->routeIs('catalog.*') ? $active : $idle }}">Katalog</a>

            @guest
                <a href="{{ $r('login') }}" class="block {{ $link }} {{ $idle }}">Masuk</a>
                <x-button :href="$r('register')" class="w-full">Daftar</x-button>
            @endguest

            @auth
                @if ($role === 'buyer')
                    <a href="{{ $r('cart.index') }}" class="flex items-center justify-between {{ $link }} {{ $idle }}">
                        Keranjang
                        @if ($cartCount > 0)
                            <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-gray-900">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ $r('orders.index') }}" class="block {{ $link }} {{ $idle }}">Pesanan</a>
                @elseif ($role === 'seller')
                    <a href="{{ $r('seller.products.index') }}" class="flex items-center justify-between {{ $link }} {{ $idle }}">
                        Dashboard Toko
                        @if ($sellerNewOrders > 0)
                            <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-gray-900">{{ $sellerNewOrders }}</span>
                        @endif
                    </a>
                @elseif ($role === 'admin')
                    <a href="{{ $r('admin.dashboard') }}" class="block {{ $link }} {{ $idle }}">Dashboard Admin</a>
                @endif

                <div class="my-2 border-t border-gray-100"></div>
                <p class="px-3 text-xs text-gray-500">Masuk sebagai <span class="font-semibold text-gray-700">{{ $user->nama }}</span></p>
                <a href="{{ $r('profile.edit') }}" class="block {{ $link }} {{ $idle }}">Profil</a>
                <form method="POST" action="{{ $r('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left {{ $link }} {{ $idle }}">Keluar</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
