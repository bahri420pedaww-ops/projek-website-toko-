{{-- Layout untuk halaman yang memakai <x-app-layout>: dashboard, profil, dan seluruh panel admin.
     Panel admin (route admin.*) memakai sidebar gaya StyleShop Admin; selain itu memakai header
     dan footer toko (dengan mode gelap). --}}
@php
    $isAdminArea = Auth::check() && Auth::user()->isAdmin() && request()->routeIs('admin.*');
    $shopName = config('shop.name', config('app.name'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $shopName }}{{ $isAdminArea ? ' - Admin' : '' }}</title>

    {{-- Mode gelap hanya untuk sisi pembeli; panel admin tidak memasangnya --}}
    @unless ($isAdminArea)
        <script>
            try { if (localStorage.getItem('styleshop-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
        </script>
    @endunless

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased {{ $isAdminArea ? 'admin-area bg-slate-100 text-slate-800' : 'bg-gray-50 text-gray-800' }}">

    @if ($isAdminArea)
        @php
            $adminNav = [
                ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'home'],
                ['admin.orders.index', 'admin.orders.*', 'Pesanan', 'clipboard'],
                ['admin.products.index', 'admin.products.*', 'Produk', 'cube'],
                ['admin.categories.index', 'admin.categories.*', 'Kategori', 'tag'],
                ['admin.customers.index', 'admin.customers.*', 'Pelanggan', 'users'],
                ['admin.shipping-methods.index', 'admin.shipping-methods.*', 'Pengiriman', 'truck'],
                ['admin.reports.index', 'admin.reports.*', 'Laporan', 'chart'],
            ];
        @endphp

        {{-- ===== PANEL ADMIN ===== --}}
        <div x-data="{ open: false }" class="min-h-screen lg:flex">

            <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

            <aside class="fixed inset-y-0 left-0 z-40 flex w-72 shrink-0 -translate-x-full transform flex-col bg-slate-900 text-slate-100 transition lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
                   :class="open ? '!translate-x-0' : ''">
                <div class="border-b border-slate-800 px-6 py-6">
                    <a href="{{ route('admin.dashboard') }}" class="block text-xl font-bold tracking-tight">
                        @php $adminParts = explode(' ', trim($shopName), 2); @endphp
                        {{ $adminParts[0] }}@if (! empty($adminParts[1]))<span class="text-indigo-400"> {{ $adminParts[1] }}</span>@endif
                        <span class="mt-1 block text-xs font-medium uppercase tracking-[0.2em] text-slate-400">Admin Panel</span>
                    </a>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                        <x-icon name="arrow" class="h-5 w-5 shrink-0" /> Lihat toko
                    </a>
                    <div class="my-2 border-b border-slate-700" aria-hidden="true"></div>

                    @foreach ($adminNav as [$routeName, $match, $label, $icon])
                        @if (\Illuminate\Support\Facades\Route::has($routeName))
                            <a href="{{ route($routeName) }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs($match) ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
                                {{ $label }}
                            </a>
                        @endif
                    @endforeach
                </nav>

                <div class="border-t border-slate-800 p-4">
                    <div class="mb-4 truncate px-2">
                        <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full rounded-xl border border-slate-700 px-4 py-3 text-left text-sm text-slate-300 transition hover:border-rose-400/40 hover:bg-rose-500/10 hover:text-rose-200">Keluar</button>
                    </form>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <div class="sticky top-0 z-20 flex items-center gap-3 border-b border-slate-200 bg-white px-5 py-4 sm:px-8">
                    <button type="button" @click="open = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Menu">
                        <x-icon name="menu" class="h-6 w-6" />
                    </button>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">{{ $shopName }}</p>
                        <div class="mt-1">
                            @isset($header)
                                {{ $header }}
                            @endisset
                        </div>
                    </div>
                    <span class="hidden text-sm text-slate-500 sm:inline">{{ Auth::user()->name }}</span>
                </div>

                <main class="pb-12">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        {{-- ===== HALAMAN AKUN (dashboard, profil) ===== --}}
        <div class="flex min-h-screen flex-col">
            @include('shop._header')

            @isset($header)
                <div class="border-b border-gray-100 bg-white">
                    <div class="mx-auto max-w-6xl px-4 py-6">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
                @include('shop._flash')
                {{ $slot }}
            </main>

            @include('shop._footer')
        </div>
    @endif
</body>
</html>
