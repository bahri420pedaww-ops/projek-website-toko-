{{-- Variabel: $product (dengan category dan images), $related (koleksi) --}}
@extends('shop.layout')

@section('title', $product->name)

@section('content')
    @php
        $images = $product->images->map(fn ($i) => asset('storage/' . $i->path))->values();
        $main = $product->images->firstWhere('is_primary', true);
        $start = $main ? max(0, $product->images->search(fn ($i) => $i->id === $main->id)) : 0;
    @endphp

    {{-- Breadcrumb --}}
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-gray-500" aria-label="Lokasi halaman">
        <a href="{{ route('home') }}" class="transition hover:text-brand-600">Beranda</a>
        <x-icon name="arrow" class="h-3.5 w-3.5 text-gray-300" />
        <a href="{{ route('shop.products.index') }}" class="transition hover:text-brand-600">Produk</a>
        @if ($product->category)
            <x-icon name="arrow" class="h-3.5 w-3.5 text-gray-300" />
            <a href="{{ route('shop.products.index', ['kategori' => $product->category->slug]) }}"
               class="transition hover:text-brand-600">{{ $product->category->name }}</a>
        @endif
        <x-icon name="arrow" class="h-3.5 w-3.5 text-gray-300" />
        <span class="truncate font-medium text-gray-900">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-14">

        {{-- KIRI: galeri --}}
        <div class="lg:sticky lg:top-24 lg:self-start" x-data="{ images: @js($images), current: {{ $start }} }">
            @if ($images->isNotEmpty())
                <div class="aspect-[4/5] overflow-hidden rounded-3xl bg-gray-100 shadow-sm ring-1 ring-gray-100">
                    <img :src="images[current]" alt="{{ $product->name }}" class="h-full w-full object-cover">
                </div>

                @if ($images->count() > 1)
                    <div class="mt-3 grid grid-cols-5 gap-2">
                        <template x-for="(src, i) in images" :key="i">
                            <button type="button" @click="current = i" :aria-label="'Foto ' + (i + 1)"
                                    class="aspect-square overflow-hidden rounded-xl bg-gray-100 outline-offset-2 transition"
                                    :class="current === i ? 'outline outline-2 outline-brand-600' : 'opacity-70 hover:opacity-100'">
                                <img :src="src" alt="" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>
                @endif
            @else
                <div class="flex aspect-[4/5] items-center justify-center rounded-3xl bg-gradient-to-br from-brand-50 to-gray-100 text-brand-600/40">
                    <x-icon name="bag" class="h-24 w-24" />
                </div>
            @endif
        </div>

        {{-- KANAN: informasi --}}
        <div class="flex flex-col">
            @if ($product->category)
                <span class="inline-flex w-fit items-center rounded-full bg-brand-600/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-brand-600">
                    {{ $product->category->name }}
                </span>
            @endif

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $product->name }}</h1>

            <p class="mt-4 text-3xl font-bold text-brand-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            <p class="mt-3 inline-flex items-center gap-2 text-sm text-gray-500">
                <span class="h-2 w-2 rounded-full {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }}"></span>
                @if ($product->stock > 0)
                    Stok tersedia: {{ $product->stock }}
                @else
                    Stok habis
                @endif
            </p>

            <div class="my-6 h-px bg-gray-100"></div>

            @if ($product->description)
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Deskripsi</h2>
                    <div class="mt-3 text-base leading-relaxed text-gray-600">{!! nl2br(e($product->description)) !!}</div>
                </div>
            @endif

            @include('shop.cart._add_form', ['product' => $product])

            <dl class="mt-8 divide-y divide-gray-100 rounded-2xl border border-gray-100 bg-white px-4 text-sm">
                <div class="flex justify-between py-3">
                    <dt class="text-gray-500">Kategori</dt>
                    <dd class="font-medium text-gray-900">{{ $product->category?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-3">
                    <dt class="text-gray-500">Berat</dt>
                    <dd class="font-medium text-gray-900">{{ number_format($product->weight_gram, 0, ',', '.') }} gram</dd>
                </div>
            </dl>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-20">
            <div class="mb-8 flex flex-col items-start gap-2">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-600">Serupa</span>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Produk lain di kategori ini</h2>
                <div class="mt-1 h-1 w-14 rounded-full bg-brand-600"></div>
            </div>
            <div class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    @include('shop.products._card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
@endsection
