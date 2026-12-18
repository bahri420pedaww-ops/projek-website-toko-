{{-- Variabel: $product (dengan category dan primaryImage). Kartu produk gaya StyleShop.
     Tombol keranjang memakai kontrak yang sama dengan halaman detail: POST route('cart.store')
     dengan product_id dan quantity. Tamu diarahkan ke halaman login. --}}
@php $soldOut = $product->stock < 1; @endphp

<article class="group flex flex-col overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm transition-all duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-gray-300/50">

    {{-- Gambar --}}
    <a href="{{ route('shop.products.show', $product->slug) }}" class="relative block h-48 overflow-hidden bg-gray-100">
        @if ($product->primaryImage)
            <img src="{{ asset('storage/' . $product->primaryImage->path) }}"
                 alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110 {{ $soldOut ? 'opacity-50' : '' }}">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-50 to-gray-100 text-sm text-gray-400">
                <x-icon name="bag" class="h-10 w-10 text-brand-600/40" />
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

        @if ($soldOut)
            <span class="absolute left-3 top-3 rounded-full bg-gray-900 px-3 py-1 text-xs font-semibold text-white">Stok habis</span>
        @endif

        <span class="absolute bottom-4 left-1/2 hidden -translate-x-1/2 translate-y-3 items-center gap-1.5 rounded-full bg-white/95 px-4 py-2 text-xs font-semibold text-gray-900 opacity-0 shadow-lg backdrop-blur transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100 md:inline-flex">
            Lihat Detail
            <x-icon name="arrow" class="h-3.5 w-3.5" />
        </span>
    </a>

    {{-- Info --}}
    <div class="flex flex-1 flex-col p-4">
        @if ($product->category)
            <p class="text-xs font-medium uppercase tracking-wider text-gray-400">{{ $product->category->name }}</p>
        @endif

        <a href="{{ route('shop.products.show', $product->slug) }}" class="mt-1 block">
            <h3 class="line-clamp-1 min-h-[1.5rem] text-lg font-semibold leading-snug text-gray-900 transition-colors duration-300 group-hover:text-brand-600">
                {{ $product->name }}
            </h3>
        </a>

        <p class="mt-3 text-2xl font-bold tracking-tight text-brand-600">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        {{-- Tombol: [ikon keranjang] [Lihat Detail] --}}
        <div class="mt-auto grid grid-cols-[3rem_minmax(0,1fr)] gap-2 pt-5">
            @if ($soldOut)
                <button type="button" disabled title="Stok habis" aria-label="Stok habis"
                        class="flex h-12 w-full cursor-not-allowed items-center justify-center rounded-xl bg-gray-200 text-gray-400">
                    <x-icon name="cart" class="h-5 w-5" />
                </button>
            @else
                @auth
                    <form action="{{ route('cart.store') }}" method="POST" class="min-w-0">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" title="Tambah ke keranjang" aria-label="Tambah {{ $product->name }} ke keranjang"
                                class="flex h-12 w-full items-center justify-center rounded-xl bg-gray-900 text-white transition duration-300 hover:bg-gray-700 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-gray-900/20 active:scale-95">
                            <x-icon name="cart" class="h-5 w-5" />
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" title="Masuk untuk membeli" aria-label="Masuk untuk membeli"
                       class="flex h-12 w-full items-center justify-center rounded-xl bg-gray-900 text-white transition duration-300 hover:bg-gray-700 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-gray-900/20 active:scale-95">
                        <x-icon name="cart" class="h-5 w-5" />
                    </a>
                @endauth
            @endif

            <a href="{{ route('shop.products.show', $product->slug) }}"
               class="flex h-12 w-full items-center justify-center gap-1.5 rounded-xl bg-brand-600 px-2 text-sm font-semibold text-white shadow-lg shadow-brand-600/30 transition duration-300 hover:bg-brand-700 hover:shadow-xl hover:shadow-brand-600/40 focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98]">
                <span class="truncate">Lihat Detail</span>
            </a>
        </div>
    </div>
</article>
