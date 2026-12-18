{{-- Variabel:
     $cart                lihat shop/cart/index
     $addresses           alamat pembeli (alamat utama pertama)
     $shippingMethods     layanan aktif: id, courier, service
     $quotes              ongkir per kombinasi: $quotes[alamat_id][layanan_id] = null (tidak melayani)
                          atau ['zone', 'billable_kg', 'cost', 'etd']
     $weightGram          berat total keranjang (gram)
     $billableKg          berat yang ditagih (kg, dibulatkan ke atas, minimal 1)
     Form POST ke route('checkout.store') dengan field: address_id, shipping_method_id, note
     Desain: StyleShop. Skrip penghitung ongkir di bawah TIDAK diubah; ia memakai id/atribut:
     checkout_form, submit_btn, shipping_total, grand_total, data-method, .js-cost, .js-etd. --}}
@extends('shop.layout')

@section('title', 'Checkout')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Checkout</h1>
        <p class="mt-1 text-sm text-gray-500">Pilih alamat dan layanan pengiriman, lalu buat pesananmu</p>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" id="checkout_form"
          class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">

            {{-- Alamat pengiriman --}}
            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Alamat Pengiriman</h2>
                    <a href="{{ route('addresses.create') }}" class="text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                        + Tambah alamat
                    </a>
                </div>

                @error('address_id') <p class="mb-3 rounded-xl bg-red-50 px-3 py-2 text-sm text-red-600">{{ $message }}</p> @enderror

                <div class="space-y-3">
                    @foreach ($addresses as $address)
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-brand-600/50 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50">
                            <input type="radio" name="address_id" value="{{ $address->id }}"
                                   class="mt-1 border-gray-300 text-brand-600 focus:ring-brand-600"
                                   @checked(old('address_id', $addresses->first()->id) == $address->id)>
                            <span class="text-sm">
                                <span class="font-semibold text-gray-900">{{ $address->label }}</span>
                                @if ($address->is_default)
                                    <span class="badge ms-1 bg-green-50 text-green-700">Utama</span>
                                @endif
                                <br>
                                <span class="font-medium text-gray-900">{{ $address->receiver_name }}</span>
                                <span class="text-gray-600">({{ $address->receiver_phone }})</span><br>
                                <span class="text-gray-600">{{ $address->full_address }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- Pengiriman --}}
            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-gray-900">Layanan Pengiriman</h2>
                <p class="mb-4 mt-1 text-xs text-gray-500">
                    Berat total {{ number_format($weightGram, 0, ',', '.') }} gram. Ongkir menyesuaikan alamat tujuan.
                </p>

                @error('shipping_method_id') <p class="mb-3 rounded-xl bg-red-50 px-3 py-2 text-sm text-red-600">{{ $message }}</p> @enderror

                <div class="space-y-3">
                    @foreach ($shippingMethods as $method)
                        <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-brand-600/50 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50"
                               data-method="{{ $method->id }}">
                            <span class="flex items-center gap-3 text-sm">
                                <input type="radio" name="shipping_method_id" value="{{ $method->id }}"
                                       class="border-gray-300 text-brand-600 focus:ring-brand-600"
                                       @checked(old('shipping_method_id') == $method->id)>
                                <span class="font-medium text-gray-900">
                                    {{ $method->courier }} {{ $method->service }}
                                    <span class="js-etd block text-xs font-normal text-gray-500"></span>
                                </span>
                            </span>
                            <span class="js-cost text-sm font-semibold text-gray-900">-</span>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- Catatan --}}
            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <label for="note" class="mb-2 block font-bold text-gray-900">Catatan untuk penjual <span class="text-sm font-normal text-gray-400">(opsional)</span></label>
                <textarea id="note" name="note" rows="2" maxlength="255" class="field">{{ old('note') }}</textarea>
                @error('note') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </section>
        </div>

        {{-- Ringkasan --}}
        <aside>
            <div class="space-y-4 rounded-3xl border border-gray-100 bg-white p-6 shadow-xl shadow-gray-200/60 sm:p-8 lg:sticky lg:top-24">
                <h2 class="text-lg font-bold text-gray-900">Ringkasan Pesanan</h2>

                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach ($cart['items'] as $line)
                        <li class="flex justify-between gap-3 py-2.5">
                            <span class="text-gray-700">{{ $line->product->name }} &times; {{ $line->quantity }}</span>
                            <span class="whitespace-nowrap font-medium text-gray-900">Rp {{ number_format($line->line_total, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($cart['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ongkos kirim</span>
                        <span id="shipping_total" class="font-semibold text-gray-900">-</span>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                    <span class="text-base font-semibold text-gray-900">Total</span>
                    <span id="grand_total" class="text-2xl font-bold text-brand-600">-</span>
                </div>

                <button id="submit_btn"
                        class="flex h-14 w-full items-center justify-center rounded-xl bg-brand-600 px-6 text-base font-bold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98] disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-400 disabled:shadow-none">
                    Buat Pesanan
                </button>
            </div>
        </aside>
    </form>

    <script>
        (function () {
            const subtotal = {{ (int) $cart['subtotal'] }};
            const quotes = @json($quotes);
            const fmt = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

            const shippingEl = document.getElementById('shipping_total');
            const totalEl = document.getElementById('grand_total');
            const submitBtn = document.getElementById('submit_btn');

            function selectedAddressId() {
                const r = document.querySelector('input[name="address_id"]:checked');
                return r ? r.value : null;
            }

            function refresh() {
                const forAddress = quotes[selectedAddressId()] || {};
                let firstAvailable = null;

                document.querySelectorAll('[data-method]').forEach(function (row) {
                    const q = forAddress[row.dataset.method];
                    const radio = row.querySelector('input[type="radio"]');
                    const costEl = row.querySelector('.js-cost');
                    const etdEl = row.querySelector('.js-etd');

                    if (q) {
                        radio.disabled = false;
                        radio.dataset.cost = q.cost;
                        costEl.textContent = fmt(q.cost);
                        etdEl.textContent = q.etd ? 'Estimasi ' + q.etd : '';
                        row.classList.remove('opacity-50');
                        if (!firstAvailable) firstAvailable = radio;
                    } else {
                        radio.disabled = true;
                        radio.checked = false;
                        delete radio.dataset.cost;
                        costEl.textContent = 'Tidak melayani tujuan ini';
                        etdEl.textContent = '';
                        row.classList.add('opacity-50');
                    }
                });

                if (!document.querySelector('input[name="shipping_method_id"]:checked') && firstAvailable) {
                    firstAvailable.checked = true;
                }
                updateTotals();
            }

            function updateTotals() {
                const sel = document.querySelector('input[name="shipping_method_id"]:checked');
                const cost = sel ? parseInt(sel.dataset.cost, 10) : 0;
                shippingEl.textContent = sel ? fmt(cost) : '-';
                totalEl.textContent = fmt(subtotal + cost);
                submitBtn.disabled = !sel;
            }

            document.querySelectorAll('input[name="address_id"]').forEach(function (r) {
                r.addEventListener('change', refresh);
            });
            document.querySelectorAll('input[name="shipping_method_id"]').forEach(function (r) {
                r.addEventListener('change', updateTotals);
            });
            refresh();

            // Cegah pesanan ganda akibat klik dua kali
            document.getElementById('checkout_form').addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
            });
        })();
    </script>
@endsection
