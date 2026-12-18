{{-- Variabel: $product
     Kontrak form: POST ke route('cart.store') dengan field product_id dan quantity.
     Tamu (belum login) diarahkan ke halaman login. --}}
@if ($product->stock < 1)
    <button type="button" disabled
            class="mt-8 inline-flex h-14 w-full cursor-not-allowed items-center justify-center rounded-xl bg-gray-200 px-6 text-base font-semibold text-gray-400 sm:w-auto sm:px-10">
        Stok habis
    </button>
@else
    @auth
        <form method="POST" action="{{ route('cart.store') }}" class="mt-8"
              x-data="{ qty: 1, max: {{ min($product->stock, 99) }} }">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <label for="quantity" class="block text-sm font-semibold text-gray-900">Jumlah</label>
            <div class="mt-2 inline-flex items-center rounded-xl border border-gray-200 bg-white shadow-sm">
                <button type="button" aria-label="Kurangi jumlah" @click="qty = Math.max(1, qty - 1)"
                        class="flex h-12 w-12 items-center justify-center rounded-l-xl text-xl text-gray-600 transition hover:bg-gray-50 hover:text-brand-600">&minus;</button>
                <input type="number" id="quantity" name="quantity" x-model.number="qty" min="1" max="{{ min($product->stock, 99) }}"
                       class="h-12 w-16 border-0 border-x border-gray-200 bg-transparent p-0 text-center text-base font-semibold text-gray-900 focus:border-brand-600 focus:outline-none focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                <button type="button" aria-label="Tambah jumlah" @click="qty = Math.min(max, qty + 1)"
                        class="flex h-12 w-12 items-center justify-center rounded-r-xl text-xl text-gray-600 transition hover:bg-gray-50 hover:text-brand-600">+</button>
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="inline-flex h-14 w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 text-base font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98] sm:w-auto sm:px-10">
                    <x-icon name="cart" class="h-5 w-5" />
                    Tambah ke Keranjang
                </button>
            </div>
        </form>
    @else
        <a href="{{ route('login') }}"
           class="mt-8 inline-flex h-14 w-full items-center justify-center rounded-xl bg-brand-600 px-6 text-base font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/30 sm:w-auto sm:px-10">
            Masuk untuk membeli
        </a>
    @endauth
@endif
