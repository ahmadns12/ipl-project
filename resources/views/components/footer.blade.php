@php
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';
@endphp

<footer class="bg-brand-800 text-brand-100">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
        <div>
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white">
                Shop<span class="text-accent-400">Ease</span>
            </a>
            <p class="mt-3 max-w-xs text-sm leading-relaxed text-brand-100">
                Platform e-commerce sederhana untuk jual beli daring: katalog multi-kategori,
                pembayaran Virtual Account, dan pelacakan pesanan lewat nomor resi.
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-white">Tautan</h3>
            <ul class="mt-3 space-y-2 text-sm">
                <li><a href="{{ route('catalog.index') }}" class="hover:text-white hover:underline">Katalog Produk</a></li>
                @guest
                    <li><a href="{{ $r('register', ['peran' => 'seller']) }}" class="hover:text-white hover:underline">Daftar sebagai Penjual</a></li>
                    <li><a href="{{ $r('login') }}" class="hover:text-white hover:underline">Masuk</a></li>
                @endguest
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-white">Tentang Proyek</h3>
            <p class="mt-3 text-sm leading-relaxed text-brand-100">
                Dibuat untuk tugas besar mata kuliah Implementasi Perangkat Lunak.
                Pembayaran pada aplikasi ini hanya simulasi untuk keperluan demo.
            </p>
        </div>
    </div>

    <div class="border-t border-brand-700">
        <p class="mx-auto max-w-7xl px-4 py-4 text-xs text-brand-200 sm:px-6 lg:px-8">
            © {{ date('Y') }} ShopEase — Tugas Besar Implementasi Perangkat Lunak, Kelompok 2
        </p>
    </div>
</footer>
