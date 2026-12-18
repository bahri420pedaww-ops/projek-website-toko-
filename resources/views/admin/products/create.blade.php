{{-- Variabel: $categories --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-bold text-slate-900">Tambah Produk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.products.store') }}"
                      enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @include('admin.products._form')

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
