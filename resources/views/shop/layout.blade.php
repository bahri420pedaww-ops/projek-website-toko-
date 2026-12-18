{{-- Layout publik toko (desain StyleShop). Logika backend dipertahankan: jumlah keranjang,
     tautan admin, status login, pesan session.
     Halaman yang butuh lebar penuh (beranda) mengisi @section('full', '1'); halaman lain
     otomatis dibungkus kontainer. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko') - {{ config('shop.name', config('app.name')) }}</title>

    {{-- Pasang mode gelap lebih awal supaya halaman tidak berkedip --}}
    <script>
        try { if (localStorage.getItem('styleshop-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 font-sans text-gray-800 antialiased">

    @include('shop._header')

    <main class="flex-1">
        @hasSection('full')
            @if (session('success') || session('warning') || session('error'))
                <div class="mx-auto max-w-6xl px-4 pt-4">@include('shop._flash')</div>
            @endif
            @yield('content')
        @else
            <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
                @include('shop._flash')
                @yield('content')
            </div>
        @endif
    </main>

    @include('shop._footer')
</body>
</html>
