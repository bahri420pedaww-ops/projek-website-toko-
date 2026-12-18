{{-- Variabel: $orders (paginator).
     Tiap pesanan: order_code, created_at, status, grand_total, items_count.
     Label dan warna status: \App\Support\OrderStatus::label($status) / ::badge($status) --}}
@extends('shop.layout')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Pesanan Saya</h1>
        <p class="mt-1 text-sm text-gray-500">Riwayat dan status semua pesananmu</p>
    </div>

    @if ($orders->isEmpty())
        <div class="rounded-3xl border border-dashed border-gray-200 bg-gray-50 px-6 py-20 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm">
                <x-icon name="clipboard" class="h-8 w-8 text-gray-400" />
            </div>
            <h2 class="mt-6 text-xl font-bold text-gray-900">Kamu belum memiliki pesanan</h2>
            <p class="mt-2 text-sm text-gray-500">Pesanan yang kamu buat akan muncul di sini.</p>
            <a href="{{ route('shop.products.index') }}"
               class="mt-6 inline-flex h-12 items-center rounded-xl bg-brand-600 px-6 text-sm font-semibold text-white shadow-md shadow-brand-600/25 transition hover:bg-brand-700">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold">Barang</th>
                            <th class="px-5 py-3 font-semibold">Total</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <a href="{{ route('orders.show', $order->order_code) }}"
                                       class="font-semibold text-brand-600 hover:text-brand-700">{{ $order->order_code }}</a>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $order->items_count }} produk</td>
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-gray-900">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                <td class="px-5 py-4">
                                    <span class="badge {{ \App\Support\OrderStatus::badge($order->status) }}">
                                        {{ \App\Support\OrderStatus::label($order->status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a href="{{ route('orders.show', $order->order_code) }}"
                                       class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-brand-600 hover:text-brand-600">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
@endsection
