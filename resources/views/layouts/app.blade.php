<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopEase — Belanja dan Berjualan Jadi Mudah')</title>
    <meta name="description" content="@yield('description', 'ShopEase: platform e-commerce sederhana dengan katalog multi-kategori, pembayaran Virtual Account, dan pelacakan pesanan.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-gray-50 print:bg-white font-sans text-gray-800 antialiased">
    <div class="print:hidden"><x-navbar /></div>
    <div class="print:hidden"><x-flash /></div>

    <main class="flex-1 print:bg-white">
        {{-- Halaman yang butuh lebar penuh (mis. landing) mendefinisikan @section('full-width', '1').
             Halaman lain otomatis dibungkus container standar. --}}
        @hasSection('full-width')
            @yield('content')
        @else
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 print:max-w-none print:p-0">
                @yield('content')
            </div>
        @endif
    </main>

    <div class="print:hidden"><x-footer /></div>
    @stack('scripts')
</body>
</html>
