{{-- Header toko (dipakai layout publik dan layout akun). Desain: StyleShop.
     Logika backend tetap: jumlah keranjang, tautan admin, status login. --}}
@php
    $cartCount = Auth::check() ? (int) Auth::user()->cartItems()->sum('quantity') : 0;
    $navLink = 'whitespace-nowrap transition hover:text-brand-600';
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-50 bg-white shadow-sm">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex h-16 items-center justify-between gap-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="shrink-0 text-2xl font-bold">
                <x-brand-name />
            </a>

            {{-- Menu dan pencarian (layar lebar) --}}
            <div class="hidden min-w-0 flex-1 items-center justify-center gap-5 md:flex">
                <nav class="flex shrink-0 items-center gap-4 text-sm font-medium lg:gap-6" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}" class="{{ $navLink }} {{ request()->routeIs('home') ? 'text-brand-600' : '' }}">Beranda</a>
                    <a href="{{ route('shop.products.index') }}" class="{{ $navLink }} {{ request()->routeIs('shop.products.*') ? 'text-brand-600' : '' }}">Produk</a>
                    <a href="{{ route('home') }}#kategori" class="{{ $navLink }}">Kategori</a>
                </nav>

                <form method="GET" action="{{ route('shop.products.index') }}" role="search" class="relative w-full min-w-0 max-w-md">
                    <label for="navbar-search-desktop" class="sr-only">Cari produk</label>
                    <input id="navbar-search-desktop" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                           class="w-full rounded-full border border-gray-200 bg-gray-50 py-2 pl-4 pr-10 text-sm outline-none transition focus:border-brand-600 focus:bg-white focus:ring-2 focus:ring-brand-100">
                    <button type="submit" aria-label="Cari"
                            class="absolute inset-y-0 right-0 inline-flex w-10 items-center justify-center text-gray-500 transition hover:text-brand-600">
                        <x-icon name="search" class="h-4 w-4" />
                    </button>
                </form>
            </div>

            {{-- Sisi kanan --}}
            <div class="flex shrink-0 items-center gap-2 text-sm sm:gap-4">

                {{-- Mode terang / gelap --}}
                <button id="theme-toggle" type="button" aria-label="Aktifkan mode gelap" aria-pressed="false"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 p-2 text-gray-700 transition-colors hover:bg-gray-200">
                    <svg class="h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 15.75A8.25 8.25 0 018.25 3.75 8.25 8.25 0 1020.25 15.75Z"/>
                    </svg>
                    <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/>
                        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
                    </svg>
                    <span id="theme-toggle-label" class="sr-only">Mode Gelap</span>
                </button>

                @auth
                    <a href="{{ route('orders.index') }}" class="hidden font-medium {{ $navLink }} sm:inline {{ request()->routeIs('orders.*') ? 'text-brand-600' : '' }}">Pesanan Saya</a>
                @endauth

                {{-- Keranjang --}}
                <a href="{{ route('cart.index') }}" class="relative inline-flex items-center font-medium {{ $navLink }}">
                    <x-icon name="cart" class="h-5 w-5 sm:hidden" />
                    <span class="hidden sm:inline">Keranjang</span>
                    @if ($cartCount > 0)
                        <span class="absolute -right-3 -top-2 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold leading-none text-white"
                              aria-label="{{ $cartCount }} barang di keranjang">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    {{-- Menu akun (layar lebar) --}}
                    <div x-data="{ menu: false }" class="relative hidden md:block" @click.outside="menu = false">
                        <button type="button" @click="menu = !menu" aria-haspopup="true" :aria-expanded="menu"
                                class="flex items-center gap-2 rounded-full border border-gray-200 py-1 pl-1 pr-3 text-sm font-medium text-gray-700 transition hover:border-brand-600 hover:text-brand-600">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">
                                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                        </button>

                        <div x-show="menu" x-cloak x-transition
                             class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl bg-white py-1 shadow-xl ring-1 ring-gray-100">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-600">Akun Saya</a>
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-600">Pesanan Saya</a>
                            <a href="{{ route('addresses.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-600">Alamat Saya</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-600">Profil</a>
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block border-t border-gray-100 px-4 py-2 text-sm font-semibold text-brand-600 hover:bg-gray-50">Panel Admin</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
                                @csrf
                                <button class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden whitespace-nowrap rounded-lg bg-brand-600 px-3 py-2 font-medium text-white transition hover:bg-brand-700 sm:px-4 md:inline-flex">Masuk</a>
                @endauth

                {{-- Tombol menu (layar kecil) --}}
                <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Menu"
                        class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 md:hidden">
                    <x-icon name="menu" x-show="!open" class="h-6 w-6" />
                    <x-icon name="close" x-show="open" x-cloak class="h-6 w-6" />
                </button>
            </div>
        </div>
    </div>

    {{-- Panel menu (layar kecil) --}}
    <div x-show="open" x-cloak x-transition class="border-t border-gray-100 bg-white md:hidden">
        <div class="mx-auto max-w-6xl space-y-1 px-4 py-3 text-sm font-medium">
            <form method="GET" action="{{ route('shop.products.index') }}" role="search" class="relative mb-3">
                <label for="navbar-search-mobile" class="sr-only">Cari produk</label>
                <input id="navbar-search-mobile" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                       class="w-full rounded-full border border-gray-200 bg-gray-50 py-2.5 pl-4 pr-11 text-sm outline-none transition focus:border-brand-600 focus:bg-white focus:ring-2 focus:ring-brand-100">
                <button type="submit" aria-label="Cari" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center text-gray-500 hover:text-brand-600">
                    <x-icon name="search" class="h-4 w-4" />
                </button>
            </form>

            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Beranda</a>
            <a href="{{ route('shop.products.index') }}" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Produk</a>
            <a href="{{ route('home') }}#kategori" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Kategori</a>

            @auth
                <div class="my-2 border-t border-gray-100"></div>
                <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Pesanan Saya</a>
                <a href="{{ route('addresses.index') }}" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Alamat Saya</a>
                <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Akun Saya</a>
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2.5 hover:bg-gray-50 hover:text-brand-600">Profil</a>
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2.5 font-semibold text-brand-600 hover:bg-gray-50">Panel Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="block w-full rounded-lg px-3 py-2.5 text-left text-red-600 hover:bg-red-50">Keluar</button>
                </form>
            @else
                <div class="my-2 border-t border-gray-100"></div>
                <a href="{{ route('login') }}" class="block rounded-lg bg-brand-600 px-3 py-2.5 text-center font-semibold text-white hover:bg-brand-700">Masuk</a>
                <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2.5 text-center hover:bg-gray-50 hover:text-brand-600">Daftar akun</a>
            @endauth
        </div>
    </div>
</header>
