{{-- Variabel: $addresses (koleksi, alamat utama paling atas).
     Tiap alamat: label, receiver_name, receiver_phone, province, city, district, postal_code,
     street_address, latitude, longitude, is_default, full_address (satu baris), map_url (atau null) --}}
@extends('shop.layout')

@section('title', 'Alamat Saya')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Alamat Saya</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola alamat pengiriman untuk checkout yang lebih cepat</p>
        </div>
        <a href="{{ route('addresses.create') }}" class="btn btn-primary">+ Tambah Alamat</a>
    </div>

    @if ($addresses->isEmpty())
        <div class="rounded-3xl border border-dashed border-gray-200 bg-gray-50 px-6 py-20 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm">
                <x-icon name="pin" class="h-8 w-8 text-gray-400" />
            </div>
            <h2 class="mt-6 text-xl font-bold text-gray-900">Belum ada alamat tersimpan</h2>
            <p class="mt-2 text-sm text-gray-500">Tambahkan alamat untuk mempercepat checkout.</p>
            <a href="{{ route('addresses.create') }}"
               class="mt-6 inline-flex h-12 items-center rounded-xl bg-brand-600 px-6 text-sm font-semibold text-white shadow-md shadow-brand-600/25 transition hover:bg-brand-700">
                Tambah Alamat
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach ($addresses as $address)
                <div class="flex flex-col rounded-2xl border bg-white p-5 shadow-sm {{ $address->is_default ? 'border-brand-600/40 ring-1 ring-brand-600/20' : 'border-gray-100' }}">
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600/10 text-brand-600">
                            <x-icon name="pin" class="h-5 w-5" />
                        </span>
                        <span class="font-bold text-gray-900">{{ $address->label }}</span>
                        @if ($address->is_default)
                            <span class="badge bg-green-50 text-green-700">Utama</span>
                        @endif
                    </div>

                    <p class="mt-3 text-sm font-semibold text-gray-900">{{ $address->receiver_name }}</p>
                    <p class="text-sm text-gray-600">{{ $address->receiver_phone }}</p>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $address->full_address }}</p>

                    @if ($address->map_url)
                        <a href="{{ $address->map_url }}" target="_blank" rel="noopener"
                           class="mt-2 inline-block text-xs font-semibold text-brand-600 hover:text-brand-700">Lihat di peta &rarr;</a>
                    @endif

                    <div class="mt-auto flex flex-wrap items-center gap-2 pt-5 text-xs font-semibold">
                        <a href="{{ route('addresses.edit', $address->id) }}"
                           class="rounded-lg border border-gray-200 px-3 py-2 text-gray-700 transition hover:border-brand-600 hover:text-brand-600">Ubah</a>

                        @unless ($address->is_default)
                            <form method="POST" action="{{ route('addresses.default', $address->id) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg border border-gray-200 px-3 py-2 text-gray-700 transition hover:border-brand-600 hover:text-brand-600">Jadikan utama</button>
                            </form>
                        @endunless

                        <form method="POST" action="{{ route('addresses.destroy', $address->id) }}"
                              onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-rose-100 px-3 py-2 text-rose-600 transition hover:bg-rose-50">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
