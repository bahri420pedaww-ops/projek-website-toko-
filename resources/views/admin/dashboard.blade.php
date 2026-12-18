{{-- Variabel: $toProcess (sudah dibayar, perlu diproses), $toShip (sedang diproses,
     perlu dikirim), $unpaid (menunggu pembayaran), $shipped (sedang dikirim)
     Desain: dashboard StyleShop Admin (kartu ringkasan + tautan menu). --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-900">Dashboard</h1>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-8">

            <div>
                <p class="text-sm text-slate-500">Ringkasan aktivitas toko</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Selamat datang kembali</h2>
            </div>

            @include('admin._flash')

            {{-- Ringkasan pesanan --}}
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['paid', 'Perlu diproses', $toProcess, 'bg-blue-50 text-blue-600', 'clipboard'],
                    ['processing', 'Perlu dikirim', $toShip, 'bg-indigo-50 text-indigo-600', 'cube'],
                    ['shipped', 'Sedang dikirim', $shipped, 'bg-purple-50 text-purple-600', 'truck'],
                    ['pending', 'Menunggu pembayaran', $unpaid, 'bg-amber-50 text-amber-600', 'alert'],
                ] as [$status, $label, $count, $tone, $icon])
                    <a href="{{ route('admin.orders.index', ['status' => $status]) }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $count }}</p>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $tone }}">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                        </div>
                        <p class="mt-5 text-sm font-semibold text-indigo-600 group-hover:text-indigo-700">Lihat pesanan <span class="ml-1">&rarr;</span></p>
                    </a>
                @endforeach
            </div>

            {{-- Menu --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h3 class="font-bold text-slate-900">Kelola Toko</h3>
                    <p class="mt-1 text-sm text-slate-500">Pintasan ke semua bagian panel admin.</p>
                </div>

                <div class="grid divide-y divide-slate-100 sm:grid-cols-2 sm:divide-y-0">
                    @foreach ([
                        ['admin.orders.index', 'Kelola Pesanan', 'Proses, kirim, dan selesaikan pesanan', 'clipboard'],
                        ['admin.reports.index', 'Laporan Penjualan', 'Ringkasan, produk terlaris, ekspor CSV', 'chart'],
                        ['admin.products.index', 'Kelola Produk', 'Produk, stok, dan gambar', 'cube'],
                        ['admin.categories.index', 'Kelola Kategori', 'Kategori dan sub-kategori', 'tag'],
                        ['admin.customers.index', 'Pelanggan dan Alamat', 'Data pelanggan dan alamat kirim', 'users'],
                        ['admin.shipping-methods.index', 'Pengiriman dan Tarif Ongkir', 'Layanan kurir dan tarif per zona', 'truck'],
                    ] as [$routeName, $title, $desc, $icon])
                        <a href="{{ route($routeName) }}"
                           class="flex items-center gap-4 px-5 py-5 transition hover:bg-slate-50 sm:px-6 sm:[&:nth-child(n+3)]:border-t sm:[&:nth-child(n+3)]:border-slate-100 sm:[&:nth-child(odd)]:border-r sm:[&:nth-child(odd)]:border-slate-100">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block font-semibold text-slate-900">{{ $title }}</span>
                                <span class="block text-sm text-slate-500">{{ $desc }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
