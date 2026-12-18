{{-- Variabel: $methods (dengan rates) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-slate-900">Pengiriman dan Tarif Ongkir</h2>
            <a href="{{ route('admin.shipping-methods.create') }}"
               class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Tambah Layanan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._flash')

            <div class="mb-4 rounded-md bg-slate-50 border p-4 text-sm text-slate-600">
                Lokasi toko (asal pengiriman):
                <span class="font-medium">{{ config('shipping.origin_city') }}, {{ config('shipping.origin_province') }}</span>.
                Ubah lewat <code>SHOP_ORIGIN_CITY</code> dan <code>SHOP_ORIGIN_PROVINCE</code> di file <code>.env</code>.
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Zona 1<br><span class="text-xs font-normal">satu kota</span></th>
                            <th class="px-4 py-3">Zona 2<br><span class="text-xs font-normal">satu provinsi</span></th>
                            <th class="px-4 py-3">Zona 3<br><span class="text-xs font-normal">satu pulau</span></th>
                            <th class="px-4 py-3">Zona 4<br><span class="text-xs font-normal">beda pulau</span></th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($methods as $method)
                            @php $rates = $method->rates->keyBy('zone'); @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $method->courier }} {{ $method->service }}</td>
                                <td class="px-4 py-3">{{ $method->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                @foreach ([1, 2, 3, 4] as $zone)
                                    <td class="px-4 py-3">
                                        @if ($rates->has($zone))
                                            Rp {{ number_format($rates[$zone]->price_per_kg, 0, ',', '.') }}/kg
                                            @if ($rates[$zone]->estimated_days)
                                                <br><span class="text-xs text-slate-500">{{ $rates[$zone]->estimated_days }}</span>
                                            @endif
                                        @else
                                            <span class="text-slate-400">tidak melayani</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.shipping-methods.edit', $method) }}"
                                       class="font-semibold text-indigo-600 hover:text-indigo-700">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada layanan pengiriman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
