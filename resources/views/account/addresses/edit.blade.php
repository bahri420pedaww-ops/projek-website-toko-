{{-- Variabel: $address --}}
@extends('shop.layout')

@section('title', 'Ubah Alamat')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Ubah Alamat</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui data alamat pengirimanmu</p>
    </div>

    <div class="max-w-2xl rounded-3xl border border-gray-100 bg-white p-6 shadow-lg shadow-gray-200/50 sm:p-8">
        <form method="POST" action="{{ route('addresses.update', $address->id) }}" class="space-y-5">
            @csrf
            @method('PUT')
            @include('account.addresses._form')

            <div class="flex items-center gap-4 pt-2">
                <button class="btn btn-primary !px-8">Perbarui</button>
                <a href="{{ route('addresses.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-brand-600">Batal</a>
            </div>
        </form>
    </div>
@endsection
