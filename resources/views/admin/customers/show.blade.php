{{-- Variabel: $customer (User), $addresses (koleksi, alamat utama paling atas),
     $orders (10 pesanan terakhir), $totalSpent (total pesanan yang sudah dibayar, rupiah).
     Tiap alamat: label, receiver_name, receiver_phone, full_address, map_url (atau null), is_default --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Detail Pelanggan</h2>
            <a href="{{ route('admin.customers.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-slate-800 mb-3">Data Akun</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                    <div>
                        <dt class="text-slate-500">Nama</dt>
                        <dd class="font-medium">{{ $customer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Email</dt>
                        <dd class="font-medium">{{ $customer->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">No. HP</dt>
                        <dd class="font-medium">{{ $customer->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Terdaftar</dt>
                        <dd class="font-medium">{{ $customer->created_at?->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Total belanja (sudah dibayar)</dt>
                        <dd class="font-medium">Rp {{ number_format($totalSpent, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-slate-800 mb-3">Pesanan Terakhir</h3>

                @if ($orders->isEmpty())
                    <p class="text-sm text-slate-500">Pelanggan ini belum pernah memesan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="text-left text-slate-600">
                                <tr>
                                    <th class="py-2 pr-4">Kode</th>
                                    <th class="py-2 pr-4">Tanggal</th>
                                    <th class="py-2 pr-4">Total</th>
                                    <th class="py-2 pr-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($orders as $order)
                                    <tr>
                                        <td class="py-2 pr-4">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="font-semibold text-indigo-600 hover:text-indigo-700">{{ $order->order_code }}</a>
                                        </td>
                                        <td class="py-2 pr-4">{{ $order->created_at->format('d M Y H:i') }}</td>
                                        <td class="py-2 pr-4">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                        <td class="py-2 pr-4">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ \App\Support\OrderStatus::badge($order->status) }}">
                                                {{ \App\Support\OrderStatus::label($order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-slate-800 mb-3">Alamat ({{ $addresses->count() }})</h3>

                @if ($addresses->isEmpty())
                    <p class="text-sm text-slate-500">Pelanggan ini belum menyimpan alamat.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($addresses as $address)
                            <div class="border rounded-md p-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold">{{ $address->label }}</span>
                                    @if ($address->is_default)
                                        <span class="text-xs font-semibold text-green-700 bg-green-50 px-2 py-0.5 rounded">Utama</span>
                                    @endif
                                </div>

                                <p class="mt-2 font-medium">{{ $address->receiver_name }}</p>
                                <p class="text-slate-600">{{ $address->receiver_phone }}</p>
                                <p class="mt-1 text-slate-600">{{ $address->full_address }}</p>

                                @if ($address->map_url)
                                    <a href="{{ $address->map_url }}" target="_blank" rel="noopener"
                                       class="mt-2 inline-block text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                                        Lihat di peta
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
