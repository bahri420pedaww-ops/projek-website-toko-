{{-- Variabel: $from, $to (Carbon), $report (array), $presets, $lowStockThreshold.
     $report['totals']        orders, revenue, goods, shipping, discount, average, items
     $report['daily']         tiap hari: date, orders, revenue, percent (untuk lebar batang)
     $report['top_products']  name, qty, revenue
     $report['status_counts'] jumlah pesanan yang DIBUAT pada rentang, per status
     $report['new_customers'] jumlah pelanggan baru
     $report['low_stock']     produk aktif dengan stok menipis --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-bold text-slate-900">Laporan Penjualan</h2>
    </x-slot>

    @php
        $t = $report['totals'];
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $query = ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                <form method="GET" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label for="from" class="block text-xs text-slate-500">Dari tanggal</label>
                        <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}"
                               class="mt-1 rounded-xl border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="to" class="block text-xs text-slate-500">Sampai tanggal</label>
                        <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}"
                               class="mt-1 rounded-xl border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Terapkan</button>
                    <a href="{{ route('admin.reports.export', $query) }}"
                       class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold uppercase rounded-md hover:bg-slate-50">
                        Unduh CSV
                    </a>
                </form>

                @error('from') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                @error('to') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                <div class="flex flex-wrap gap-2 text-xs">
                    @foreach ($presets as $label => [$presetFrom, $presetTo])
                        <a href="{{ route('admin.reports.index', ['from' => $presetFrom, 'to' => $presetTo]) }}"
                           class="px-3 py-1 rounded-full border {{ $presetFrom === $query['from'] && $presetTo === $query['to'] ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 hover:bg-slate-50' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-slate-500">
                    Penjualan = pesanan yang pembayarannya berhasil, dihitung pada tanggal pembayaran.
                    Pesanan yang belum dibayar atau dibatalkan tidak masuk pendapatan.
                </p>
            </div>

            {{-- Kartu ringkasan --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Total pendapatan</p>
                    <p class="mt-1 text-xl font-bold text-green-700">{{ $rupiah($t['revenue']) }}</p>
                    <p class="mt-1 text-xs text-slate-400">
                        Barang {{ $rupiah($t['goods']) }} &middot; Ongkir {{ $rupiah($t['shipping']) }}
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Pesanan lunas</p>
                    <p class="mt-1 text-xl font-bold">{{ $t['orders'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $t['items'] }} barang terjual</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Rata-rata per pesanan</p>
                    <p class="mt-1 text-xl font-bold">{{ $rupiah($t['average']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">Pelanggan baru</p>
                    <p class="mt-1 text-xl font-bold">{{ $report['new_customers'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Penjualan per hari --}}
                <section class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold mb-3">Penjualan per Hari</h3>

                    @if ($t['orders'] === 0)
                        <p class="text-sm text-slate-500">Belum ada penjualan pada rentang ini.</p>
                    @else
                        <div class="max-h-96 overflow-y-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-slate-600 sticky top-0 bg-white">
                                    <tr>
                                        <th class="py-2 pr-4">Tanggal</th>
                                        <th class="py-2 pr-4">Pesanan</th>
                                        <th class="py-2 pr-4">Pendapatan</th>
                                        <th class="py-2 w-1/3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($report['daily'] as $day)
                                        <tr>
                                            <td class="py-2 pr-4 whitespace-nowrap">{{ $day['date']->format('d M Y') }}</td>
                                            <td class="py-2 pr-4">{{ $day['orders'] }}</td>
                                            <td class="py-2 pr-4 whitespace-nowrap">{{ $rupiah($day['revenue']) }}</td>
                                            <td class="py-2">
                                                @if ($day['percent'] > 0)
                                                    <div class="h-2 rounded bg-indigo-500" style="width: {{ $day['percent'] }}%"></div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                {{-- Status pesanan yang dibuat --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold mb-1">Pesanan Dibuat</h3>
                    <p class="text-xs text-slate-400 mb-3">Berdasarkan tanggal pesanan dibuat, per status saat ini.</p>
                    <ul class="space-y-2 text-sm">
                        @foreach ($report['status_counts'] as $status => $count)
                            <li class="flex items-center justify-between">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ \App\Support\OrderStatus::badge($status) }}">
                                    {{ \App\Support\OrderStatus::label($status) }}
                                </span>
                                <span class="font-medium">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Produk terlaris --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold mb-3">Produk Terlaris</h3>

                    @if (empty($report['top_products']))
                        <p class="text-sm text-slate-500">Belum ada produk terjual pada rentang ini.</p>
                    @else
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-slate-600">
                                <tr>
                                    <th class="py-2 pr-4">#</th>
                                    <th class="py-2 pr-4">Produk</th>
                                    <th class="py-2 pr-4">Terjual</th>
                                    <th class="py-2">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($report['top_products'] as $i => $product)
                                    <tr>
                                        <td class="py-2 pr-4">{{ $i + 1 }}</td>
                                        <td class="py-2 pr-4">{{ $product['name'] }}</td>
                                        <td class="py-2 pr-4">{{ $product['qty'] }}</td>
                                        <td class="py-2 whitespace-nowrap">{{ $rupiah($product['revenue']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </section>

                {{-- Stok menipis --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-semibold mb-1">Stok Menipis</h3>
                    <p class="text-xs text-slate-400 mb-3">Produk aktif dengan stok {{ $lowStockThreshold }} atau kurang (tidak terpengaruh filter tanggal).</p>

                    @if ($report['low_stock']->isEmpty())
                        <p class="text-sm text-slate-500">Semua stok aman.</p>
                    @else
                        <ul class="divide-y divide-slate-100 text-sm">
                            @foreach ($report['low_stock'] as $product)
                                <li class="py-2 flex items-center justify-between">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="font-semibold text-indigo-600 hover:text-indigo-700">{{ $product->name }}</a>
                                    <span class="font-semibold {{ $product->stock === 0 ? 'text-red-600' : 'text-yellow-700' }}">
                                        {{ $product->stock === 0 ? 'Habis' : 'Sisa ' . $product->stock }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
