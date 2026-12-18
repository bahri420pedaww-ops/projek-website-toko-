{{-- Halaman depan. Variabel: $categories (kategori utama aktif, dengan products_count), $products (8 terbaru).
     Desain: StyleShop (hero, keunggulan, kategori, produk pilihan). --}}
@extends('shop.layout')

@section('title', 'Beranda')
@section('full', '1')

@section('content')
@php
    $shopName = config('shop.name', config('app.name'));
    $heroA = $products->get(0);
    $heroB = $products->get(1);
@endphp

{{-- ================= HERO ================= --}}
<section class="ss-home-backdrop relative overflow-hidden">
    <div class="ss-home-grid pointer-events-none absolute inset-0 opacity-80" aria-hidden="true"></div>
    <div class="ss-dots pointer-events-none absolute inset-0 opacity-35" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-40 -top-48 h-[34rem] w-[34rem] rounded-full bg-rose-300/30 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-40 bottom-[-8rem] h-[28rem] w-[28rem] rounded-full bg-slate-400/15 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-32 -top-40 z-0 h-[34rem] w-[34rem] rounded-full border border-brand-600/10" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-20 -top-28 z-0 h-[28rem] w-[28rem] rounded-full border border-brand-600/10" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-8 -top-16 z-0 h-[22rem] w-[22rem] rounded-full border border-white/70 bg-white/10" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-16 left-[12%] z-0 h-40 w-40 rotate-12 rounded-[2rem] border border-brand-600/10 bg-gradient-to-br from-brand-600/15 to-white/10 blur-[1px]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute left-[46%] top-16 z-0 hidden h-16 w-16 rotate-45 rounded-2xl border border-brand-600/15 bg-white/30 shadow-lg backdrop-blur sm:block" aria-hidden="true"></div>

    <div class="ss-container relative z-10 py-14 sm:py-20 lg:py-24">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-16">

            {{-- Teks --}}
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-600/20 bg-white/80 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-brand-600 shadow-sm backdrop-blur">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-600"></span>
                    Produk Terbaru
                </span>

                <h1 class="mt-6 text-4xl font-bold leading-[1.1] tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                    Belanja mudah di
                    <span class="relative inline-block text-brand-600">
                        {{ $shopName }}
                        <svg class="absolute -bottom-2 left-0 h-3 w-full text-brand-600/30" viewBox="0 0 200 12" preserveAspectRatio="none" fill="none" aria-hidden="true">
                            <path d="M2 9C50 3 150 3 198 9" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-gray-500 sm:text-lg">
                    Temukan beragam produk pilihan untuk kebutuhanmu, mudah dipesan dan langsung diantar ke rumah.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="#produk"
                       class="inline-flex h-14 items-center justify-center gap-2 rounded-xl bg-brand-600 px-8 text-base font-semibold text-white shadow-lg shadow-brand-600/30 transition duration-300 hover:-translate-y-0.5 hover:bg-brand-700 hover:shadow-xl hover:shadow-brand-600/40 focus:outline-none focus:ring-4 focus:ring-brand-600/30">
                        Belanja Sekarang
                        <x-icon name="arrow" class="h-5 w-5" />
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                           class="inline-flex h-14 items-center justify-center rounded-xl border border-gray-200 bg-white px-8 text-base font-semibold text-gray-900 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-gray-900 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-gray-900/10">
                            Daftar Gratis
                        </a>
                    @else
                        <a href="#kategori"
                           class="inline-flex h-14 items-center justify-center rounded-xl border border-gray-200 bg-white px-8 text-base font-semibold text-gray-900 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-gray-900 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-gray-900/10">
                            Lihat Kategori
                        </a>
                    @endguest
                </div>
            </div>

            {{-- Kolase visual --}}
            <div class="relative mx-auto h-[420px] w-full max-w-md sm:h-[520px] lg:max-w-none">
                <div class="absolute inset-6 rounded-[2.5rem] bg-gradient-to-br from-brand-600/15 via-brand-600/5 to-transparent"></div>

                <div class="absolute right-0 top-0 w-[66%] overflow-hidden rounded-3xl bg-gray-100 shadow-2xl shadow-gray-900/15 ring-1 ring-black/5">
                    <div class="aspect-[4/5]">
                        @if ($heroA?->primaryImage)
                            <img src="{{ asset('storage/' . $heroA->primaryImage->path) }}" alt="{{ $heroA->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-100 to-gray-100 text-brand-600/60">
                                <x-icon name="bag" class="h-20 w-20" />
                            </div>
                        @endif
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 w-[48%] overflow-hidden rounded-3xl border-4 border-white bg-gray-100 shadow-2xl shadow-gray-900/15">
                    <div class="aspect-square">
                        @if ($heroB?->primaryImage)
                            <img src="{{ asset('storage/' . $heroB->primaryImage->path) }}" alt="{{ $heroB->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-gray-100 to-brand-50 text-brand-600/50">
                                <x-icon name="cube" class="h-14 w-14" />
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= KATEGORI ================= --}}
@if ($categories->isNotEmpty())
    <section id="kategori" class="scroll-mt-24 border-b border-gray-100 bg-white">
        <div class="ss-container py-12 sm:py-14">
            <div class="mb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-600">Jelajahi</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Kategori Pilihan</h2>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <a href="{{ route('shop.products.index', ['kategori' => $category->slug]) }}"
                       class="group flex min-h-20 items-center justify-between gap-3 rounded-2xl border border-gray-100 bg-gray-50 px-4 py-4 transition duration-300 hover:border-brand-600/40 hover:bg-brand-50 hover:shadow-md">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white text-brand-600 shadow-sm">
                                <x-icon name="tag" class="h-6 w-6" />
                            </span>
                            <span class="min-w-0">
                                <span class="block truncate text-lg font-semibold text-gray-800 transition group-hover:text-brand-600">{{ $category->name }}</span>
                                <span class="text-xs text-gray-500">{{ $category->products_count }} produk</span>
                            </span>
                        </div>
                        <x-icon name="arrow" class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-brand-600" />
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@else
    <div id="kategori"></div>
@endif

{{-- ================= PRODUK TERBARU ================= --}}
<section id="produk" class="scroll-mt-24 bg-gray-50/60">
    <div class="ss-container py-16 sm:py-20">

        <div class="mb-12 flex flex-col items-start gap-2">
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-600">Katalog</span>
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Produk Terbaru</h2>
            <div class="mt-2 h-1 w-14 rounded-full bg-brand-600"></div>
            <div class="mt-3 flex w-full flex-wrap items-center justify-between gap-2">
                <p class="text-sm text-gray-500 sm:text-base">Temukan favoritmu hari ini</p>
                <a href="{{ route('shop.products.index') }}" class="text-sm font-semibold text-brand-600 transition hover:text-brand-700">Lihat semua produk &rarr;</a>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="rounded-3xl border border-dashed border-gray-200 bg-white px-6 py-16 text-center text-gray-500">
                Produk belum tersedia. Silakan kembali lagi nanti.
            </div>
        @else
            <div class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    @include('shop.products._card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
