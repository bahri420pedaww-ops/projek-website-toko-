{{-- Variabel: $method (dengan rates) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-bold text-slate-900">Ubah Layanan Pengiriman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @include('admin._flash')

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.shipping-methods.update', $method) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('admin.shipping._form')

                    <div class="flex items-center gap-4">
                        <x-primary-button>Perbarui</x-primary-button>
                        <a href="{{ route('admin.shipping-methods.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
