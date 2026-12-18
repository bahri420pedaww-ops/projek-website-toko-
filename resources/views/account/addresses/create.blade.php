{{-- Tanpa variabel khusus. --}}
@extends('shop.layout')

@section('title', 'Tambah Alamat')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Tambah Alamat</h1>
        <p class="mt-1 text-sm text-gray-500">Isi manual atau tandai lokasi di peta</p>
    </div>

    <div class="max-w-2xl rounded-3xl border border-gray-100 bg-white p-6 shadow-lg shadow-gray-200/50 sm:p-8">
        <form method="POST" action="{{ route('addresses.store') }}" class="space-y-5">
            @csrf
            @include('account.addresses._form')

            <div class="flex items-center gap-4 pt-2">
                <button class="btn btn-primary !px-8">Simpan</button>
                <a href="{{ route('addresses.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-brand-600">Batal</a>
            </div>
        </form>
    </div>
@endsection
