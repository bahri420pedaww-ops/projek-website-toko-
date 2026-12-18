{{-- Variabel: $products (paginator), $categories (dengan children),
     $selectedCategory (boleh null), $keyword, $sort --}}
@extends('shop.layout')

@section('title', $selectedCategory?->name ?? 'Produk')
@section('full', '1')

@section('content')
    {{-- Banner halaman --}}
    <section class="relative overflow-hidden" style="background-image: url('{{ asset('images/bg-dark.jpg') }}'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
        <div class="relative z-10 mx-auto max-w-6xl px-4 py-10">
            <h1 class="text-3xl font-bold text-white">{{ $selectedCategory?->name ?? 'Semua Produk' }}</h1>
            <p class="mt-2 text-gray-300">
                @if ($keyword !== '' && $keyword !== null)
                    Hasil pencarian &ldquo;{{ $keyword }}&rdquo;
                @else
                    Temukan produk favoritmu.
                @endif
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-8 md:flex md:gap-8">

        {{-- Kategori: daftar di desktop, lipat di mobile --}}
        <aside class="mb-6 md:mb-0 md:w-52 md:shrink-0">
            <details class="group md:hidden" @if($selectedCategory) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg bg-white px-4 py-2.5 text-sm font-semibold shadow-sm">
                    Kategori
                    <svg class="h-4 w-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 9l6 6 6-6"/></svg>
                </summary>
                <div class="mt-3">@include('shop.products._categories')</div>
            </details>
            <div class="hidden md:block">
                <h2 class="mb-3 text-lg font-bold">Kategori</h2>
                @include('shop.products._categories')
            </div>
        </aside>

        <section class="min-w-0 flex-1">
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <p class="text-sm text-gray-500">{{ $products->total() }} produk</p>

                <form method="GET" action="{{ route('shop.products.index') }}" class="flex flex-wrap items-center gap-2 text-sm">
                    @if ($selectedCategory)
                        <input type="hidden" name="kategori" value="{{ $selectedCategory->slug }}">
                    @endif
                    <label class="sr-only" for="q">Cari produk</label>
                    <input id="q" type="search" name="q" value="{{ $keyword }}" placeholder="Cari produk"
                           class="field !w-full !py-2 sm:!w-52">
                    <label class="text-gray-500" for="sort">Urutkan:</label>
                    <select id="sort" name="sort" onchange="this.form.submit()" class="field !w-auto !py-2 pe-9">
                        <option value="terbaru"  @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
                        <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option>
                    </select>
                    <button class="btn btn-primary !py-2">Cari</button>
                </form>
            </div>

            @if ($products->isEmpty())
                <div class="rounded-3xl border border-dashed border-gray-200 bg-white px-6 py-16 text-center">
                    <p class="font-semibold text-gray-900">Produk tidak ditemukan</p>
                    <p class="mt-1 text-sm text-gray-500">Coba kata kunci lain atau lihat semua kategori.</p>
                    <a href="{{ route('shop.products.index') }}" class="btn btn-secondary mt-5">Lihat semua produk</a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        @include('shop.products._card', ['product' => $product])
                    @endforeach
                </div>

                <div class="mt-10">{{ $products->links() }}</div>
            @endif
        </section>
    </div>
@endsection
