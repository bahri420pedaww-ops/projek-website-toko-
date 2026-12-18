{{-- Footer toko. Desain: StyleShop (putih, garis atas, teks abu-abu). --}}
@php $shopName = config('shop.name', config('app.name')); @endphp

<footer class="mt-16 border-t border-gray-100 bg-white">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:grid-cols-2 md:grid-cols-4">
        <div class="sm:col-span-2">
            <p class="text-2xl font-bold"><x-brand-name /></p>
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-gray-500">
                Temukan beragam produk pilihan untuk kebutuhan sehari-harimu, dengan proses belanja yang mudah dan nyaman.
            </p>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-900">Belanja</p>
            <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                <li><a href="{{ route('shop.products.index') }}" class="transition hover:text-brand-600">Semua produk</a></li>
                <li><a href="{{ route('home') }}#kategori" class="transition hover:text-brand-600">Kategori</a></li>
                <li><a href="{{ route('cart.index') }}" class="transition hover:text-brand-600">Keranjang</a></li>
            </ul>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-900">Akun</p>
            <ul class="mt-4 space-y-2.5 text-sm text-gray-500">
                @auth
                    <li><a href="{{ route('dashboard') }}" class="transition hover:text-brand-600">Akun saya</a></li>
                    <li><a href="{{ route('orders.index') }}" class="transition hover:text-brand-600">Pesanan saya</a></li>
                    <li><a href="{{ route('addresses.index') }}" class="transition hover:text-brand-600">Alamat saya</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="transition hover:text-brand-600">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="transition hover:text-brand-600">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>

    <div class="border-t border-gray-100 py-5 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} {{ $shopName }}. Semua hak dilindungi.
    </div>
</footer>
