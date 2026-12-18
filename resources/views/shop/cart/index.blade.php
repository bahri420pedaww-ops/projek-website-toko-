{{-- Variabel: $cart (array)
     $cart['items']          koleksi baris: id, product (bisa null), quantity, unit_price,
                             line_total, max_quantity, problem (teks atau null)
     $cart['subtotal']       total harga baris yang valid (rupiah)
     $cart['total_quantity'] jumlah barang yang valid
     $cart['has_problem']    true jika ada baris bermasalah (stok/produk)
     $cart['is_empty']       true jika keranjang kosong
     Desain: StyleShop (kartu item + ringkasan pesanan di samping). --}}
@extends('shop.layout')

@section('title', 'Keranjang')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Keranjang Belanja</h1>
        <p class="mt-1 text-sm text-gray-500">Periksa kembali pesananmu sebelum checkout</p>
    </div>

    @if ($cart['is_empty'])
        {{-- KERANJANG KOSONG --}}
        <div class="rounded-3xl border border-dashed border-gray-200 bg-gray-50 px-6 py-20 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm">
                <x-icon name="cart" class="h-8 w-8 text-gray-400" />
            </div>
            <h2 class="mt-6 text-xl font-bold text-gray-900">Keranjangmu masih kosong</h2>
            <p class="mt-2 text-sm text-gray-500">Yuk, temukan produk favoritmu.</p>
            <a href="{{ route('shop.products.index') }}"
               class="mt-6 inline-flex h-12 items-center rounded-xl bg-brand-600 px-6 text-sm font-semibold text-white shadow-md shadow-brand-600/25 transition hover:bg-brand-700">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            {{-- DAFTAR ITEM --}}
            <div class="space-y-4 lg:col-span-2">
                @foreach ($cart['items'] as $line)
                    <div class="flex gap-4 rounded-2xl border bg-white p-4 shadow-sm sm:gap-6 sm:p-5 {{ $line->problem ? 'border-red-200 bg-red-50' : 'border-gray-100' }}">

                        <div class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-gray-100 sm:h-32 sm:w-32">
                            @if ($line->product?->primaryImage)
                                <img src="{{ asset('storage/' . $line->product->primaryImage->path) }}"
                                     alt="{{ $line->product->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-gray-300">
                                    <x-icon name="bag" class="h-8 w-8" />
                                </div>
                            @endif
                        </div>

                        <div class="flex min-w-0 flex-1 flex-col">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    @if ($line->product)
                                        <a href="{{ route('shop.products.show', $line->product->slug) }}"
                                           class="line-clamp-2 text-base font-semibold text-gray-900 transition hover:text-brand-600 sm:text-lg">{{ $line->product->name }}</a>
                                    @else
                                        <span class="text-base font-semibold text-gray-500 sm:text-lg">Produk tidak tersedia</span>
                                    @endif
                                    <p class="mt-1 text-sm text-gray-500">
                                        Rp {{ number_format($line->unit_price, 0, ',', '.') }} / pcs
                                    </p>
                                    @if ($line->problem)
                                        <p class="mt-1 text-xs font-medium text-red-600">{{ $line->problem }}</p>
                                    @endif
                                </div>

                                {{-- Hapus --}}
                                <form method="POST" action="{{ route('cart.destroy', $line->id) }}"
                                      onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus item" aria-label="Hapus item"
                                            class="rounded-lg p-2 text-gray-400 transition hover:bg-red-50 hover:text-red-600">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <div class="mt-auto flex flex-wrap items-end justify-between gap-3 pt-4">
                                {{-- Ubah jumlah --}}
                                @if ($line->product && $line->max_quantity > 0)
                                    <form method="POST" action="{{ route('cart.update', $line->id) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $line->quantity }}"
                                               min="1" max="{{ $line->max_quantity }}" aria-label="Jumlah"
                                               class="h-10 w-20 rounded-xl border border-gray-200 bg-white px-2 py-0 text-center text-sm font-semibold text-gray-900 shadow-sm focus:border-brand-600 focus:outline-none focus:ring-4 focus:ring-brand-600/10">
                                        <button type="submit"
                                                class="h-10 rounded-xl border border-gray-200 px-3 text-sm font-medium text-gray-700 transition hover:border-gray-900 hover:text-gray-900">
                                            Perbarui
                                        </button>
                                    </form>
                                @else
                                    <p class="text-sm text-gray-500">Jumlah: <span class="font-semibold text-gray-900">{{ $line->quantity }}</span></p>
                                @endif

                                <p class="text-lg font-bold text-gray-900">
                                    Rp {{ number_format($line->line_total, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <a href="{{ route('shop.products.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 transition hover:text-brand-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Lanjut Belanja
                    </a>

                    <form method="POST" action="{{ route('cart.clear') }}"
                          onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-medium text-red-600 transition hover:underline">Kosongkan keranjang</button>
                    </form>
                </div>
            </div>

            {{-- RINGKASAN PESANAN --}}
            <aside class="lg:col-span-1">
                <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-xl shadow-gray-200/60 sm:p-8 lg:sticky lg:top-24">
                    <h2 class="text-lg font-bold text-gray-900">Ringkasan Pesanan</h2>

                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Jumlah barang</dt>
                            <dd class="font-semibold text-gray-900">{{ $cart['total_quantity'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Subtotal</dt>
                            <dd class="font-semibold text-gray-900">Rp {{ number_format($cart['subtotal'], 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500">Ongkos kirim</dt>
                            <dd class="text-gray-500">Dihitung saat checkout</dd>
                        </div>
                    </dl>

                    <div class="my-6 h-px bg-gray-100"></div>

                    <div class="flex items-center justify-between">
                        <span class="text-base font-semibold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-brand-600">Rp {{ number_format($cart['subtotal'], 0, ',', '.') }}</span>
                    </div>

                    @if ($cart['has_problem'])
                        <p class="mt-5 rounded-xl bg-red-50 p-3 text-xs text-red-600">
                            Ada produk bermasalah (stok atau ketersediaan). Perbaiki dulu sebelum checkout.
                        </p>
                        <button type="button" disabled
                                class="mt-4 flex h-14 w-full cursor-not-allowed items-center justify-center rounded-xl bg-gray-200 px-6 text-base font-bold text-gray-400">
                            Lanjut ke Checkout
                        </button>
                    @else
                        <a href="{{ route('checkout.index') }}"
                           class="mt-8 flex h-14 w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 text-base font-bold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98]">
                            Lanjut ke Checkout
                            <x-icon name="arrow" class="h-5 w-5" />
                        </a>
                    @endif
                </div>
            </aside>
        </div>
    @endif
@endsection
