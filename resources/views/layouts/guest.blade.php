{{-- Layout halaman masuk, daftar, dan lupa password. Desain: halaman login StyleShop
     (latar foto gelap, panel merek di kiri, kartu formulir di kanan). --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('shop.name', config('app.name', 'Laravel')) }}</title>

    <script>
        try { if (localStorage.getItem('styleshop-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    @php
        $shopName = config('shop.name', config('app.name'));
        $initial = strtoupper(mb_substr($shopName, 0, 1));
    @endphp

    <section class="relative isolate min-h-screen overflow-hidden"
             style="background-image: url('{{ asset('images/bg-dark.jpg') }}'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 z-0 bg-slate-950/70" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 top-0 z-10 h-full w-56 -skew-x-12 bg-gradient-to-r from-red-700/45 to-transparent" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-24 top-0 z-10 h-full w-56 skew-x-12 bg-gradient-to-l from-brand-600/35 to-transparent" aria-hidden="true"></div>

        <div class="relative z-20 mx-auto grid min-h-screen w-full max-w-6xl items-center gap-10 px-4 py-12 sm:px-8 lg:grid-cols-2 lg:gap-16">

            {{-- Panel merek (layar lebar) --}}
            <div class="hidden text-white lg:block">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-600 text-lg font-bold shadow-lg shadow-brand-600/30">{{ $initial }}</span>
                    <span class="text-xl font-bold tracking-tight">{{ $shopName }}</span>
                </a>

                <p class="mt-16 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-gray-200 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                    Selamat datang
                </p>
                <h1 class="mt-6 max-w-xl text-5xl font-bold leading-tight tracking-tight xl:text-6xl">
                    Belanja mudah di
                    <span class="text-red-400">{{ $shopName }}.</span>
                </h1>
                <div class="mt-10 flex items-center gap-3 text-sm text-gray-300">
                    <span class="h-px w-12 bg-red-500"></span>
                    &copy; {{ date('Y') }} {{ $shopName }}
                </div>
            </div>

            {{-- Formulir --}}
            <div class="mx-auto w-full max-w-md">
                <div class="mb-7 text-center lg:hidden">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-lg font-bold text-white">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-sm">{{ $initial }}</span>
                        {{ $shopName }}
                    </a>
                </div>

                <div class="rounded-3xl bg-white p-7 shadow-2xl sm:p-10">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-sm">
                    <a href="{{ route('shop.products.index') }}" class="text-gray-300 transition hover:text-white">
                        &larr; Lihat produk tanpa masuk
                    </a>
                </p>
            </div>
        </div>
    </section>
</body>
</html>
