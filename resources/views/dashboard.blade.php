{{-- Halaman "Akun Saya" setelah masuk. --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-900">Akun Saya</h1>
    </x-slot>

    <div class="space-y-6">
        <div class="card flex flex-wrap items-center justify-between gap-4 p-6">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-100 text-xl font-bold text-brand-700">
                    {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                </span>
                <div>
                    <p class="text-lg font-semibold text-gray-900">Halo, {{ Auth::user()->name }}!</p>
                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                </div>
            </div>

            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">Buka Panel Admin</a>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('orders.index') }}" class="card flex flex-col gap-3 p-5 transition hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="clipboard" /></span>
                <span class="font-semibold text-gray-900">Pesanan Saya</span>
                <span class="text-sm text-gray-500">Lihat status dan riwayat pesanan.</span>
            </a>
            <a href="{{ route('cart.index') }}" class="card flex flex-col gap-3 p-5 transition hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="cart" /></span>
                <span class="font-semibold text-gray-900">Keranjang</span>
                <span class="text-sm text-gray-500">Lanjutkan belanja dan checkout.</span>
            </a>
            <a href="{{ route('addresses.index') }}" class="card flex flex-col gap-3 p-5 transition hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="pin" /></span>
                <span class="font-semibold text-gray-900">Alamat Saya</span>
                <span class="text-sm text-gray-500">Kelola alamat pengiriman.</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="card flex flex-col gap-3 p-5 transition hover:shadow-md">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="user" /></span>
                <span class="font-semibold text-gray-900">Profil</span>
                <span class="text-sm text-gray-500">Ubah data akun dan password.</span>
            </a>
        </div>

        <a href="{{ route('shop.products.index') }}" class="btn btn-primary">Mulai belanja</a>
    </div>
</x-app-layout>
