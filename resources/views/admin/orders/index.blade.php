{{-- Variabel: $orders (paginator), $status (filter aktif atau null),
     $keyword, $counts (jumlah pesanan per status).
     Tiap pesanan: order_code, created_at, receiver_name, grand_total, status, items_count, user --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-bold text-slate-900">Pesanan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._flash')

            {{-- Tab status --}}
            <div class="mb-4 flex flex-wrap gap-2 text-sm">
                <a href="{{ route('admin.orders.index', array_filter(['q' => $keyword])) }}"
                   class="px-3 py-1 rounded-full border {{ $status === null ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700' }}">
                    Semua ({{ $counts->sum() }})
                </a>
                @foreach (\App\Support\OrderStatus::LABELS as $key => $label)
                    <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $keyword])) }}"
                       class="px-3 py-1 rounded-full border {{ $status === $key ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700' }}">
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari kode, penerima, nama atau email pembeli"
                       class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-80">
                <button class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Cari</button>
            </form>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Pembeli</th>
                            <th class="px-4 py-3">Penerima</th>
                            <th class="px-4 py-3">Barang</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $order->order_code }}</td>
                                <td class="px-4 py-3">{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3">{{ $order->user?->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $order->receiver_name }}</td>
                                <td class="px-4 py-3">{{ $order->items_count }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ \App\Support\OrderStatus::badge($order->status) }}">
                                        {{ \App\Support\OrderStatus::label($order->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="font-semibold text-indigo-600 hover:text-indigo-700">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-slate-500">Tidak ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
