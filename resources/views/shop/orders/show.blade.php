{{-- Variabel: $order dengan relasi items, histories, shippingMethod, shipment, payments.
     order: order_code, status, created_at, receiver_name, receiver_phone, shipping_address,
            city_name, province_name, postal_code, total_weight_gram, subtotal, shipping_cost,
            shipping_etd (bisa null), discount_total, grand_total, note
     items: product_name, price, quantity, subtotal (dihitung)
     histories: status, note, created_at
     payments: gateway_order_id, status, payment_type, paid_at, created_at
     shipment: tracking_number, shipped_at, delivered_at (bisa null)
     Aksi pembeli (POST, @csrf): orders.cancel (status pending) | orders.receive (status shipped)
     Pembaruan otomatis (status pending): skrip di bagian bawah memanggil route('payments.status')
     tiap 5 detik lalu memuat ulang halaman begitu status berubah. --}}
@extends('shop.layout')

@section('title', 'Pesanan ' . $order->order_code)

@section('content')
    <nav class="mb-4 text-sm" aria-label="Lokasi halaman">
        <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1 text-gray-500 transition hover:text-brand-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Semua pesanan
        </a>
    </nav>

    <div class="mb-8 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $order->order_code }}</h1>
            <p class="mt-1 text-sm text-gray-500">Dibuat {{ $order->created_at->format('d M Y H:i') }}</p>
        </div>
        <span class="badge !px-4 !py-1.5 !text-sm {{ \App\Support\OrderStatus::badge($order->status) }}">
            {{ \App\Support\OrderStatus::label($order->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">

            {{-- Isi pesanan --}}
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Produk</th>
                                <th class="px-5 py-3 font-semibold">Harga</th>
                                <th class="px-5 py-3 font-semibold">Jumlah</th>
                                <th class="px-5 py-3 text-right font-semibold">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-5 py-4 font-medium text-gray-900">{{ $item->product_name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $item->quantity }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Pengiriman --}}
            <section class="rounded-2xl border border-gray-100 bg-white p-6 text-sm shadow-sm">
                <h2 class="mb-3 flex items-center gap-2 font-bold text-gray-900">
                    <x-icon name="truck" class="h-5 w-5 text-brand-600" /> Pengiriman
                </h2>
                <p class="font-semibold text-gray-900">{{ $order->receiver_name }} <span class="font-normal text-gray-600">({{ $order->receiver_phone }})</span></p>
                <p class="mt-1 text-gray-600">
                    {{ $order->shipping_address }}, {{ $order->city_name }}, {{ $order->province_name }}
                    {{ $order->postal_code }}
                </p>
                <p class="mt-3 text-gray-600">
                    Layanan: <span class="font-medium text-gray-900">{{ $order->shippingMethod->courier }} {{ $order->shippingMethod->service }}</span>
                    @if ($order->shipping_etd)
                        &middot; Estimasi {{ $order->shipping_etd }}
                    @endif
                </p>
                @if ($order->total_weight_gram > 0)
                    <p class="text-gray-600">Berat: {{ number_format($order->total_weight_gram, 0, ',', '.') }} gram</p>
                @endif
                @if ($order->shipment?->tracking_number)
                    <p class="mt-1 text-gray-600">No. resi: <span class="font-semibold text-gray-900">{{ $order->shipment->tracking_number }}</span>
                        @if ($order->shipment->shipped_at)
                            <span class="text-xs text-gray-400">(dikirim {{ $order->shipment->shipped_at->format('d M Y') }})</span>
                        @endif
                    </p>
                @endif
                @if ($order->note)
                    <p class="mt-3 rounded-xl bg-gray-50 px-3 py-2 text-gray-600">Catatan: {{ $order->note }}</p>
                @endif
            </section>

            {{-- Pembayaran --}}
            @if ($order->payments->isNotEmpty())
                <section class="rounded-2xl border border-gray-100 bg-white p-6 text-sm shadow-sm">
                    <h2 class="mb-4 flex items-center gap-2 font-bold text-gray-900">
                        <x-icon name="shield" class="h-5 w-5 text-brand-600" /> Pembayaran
                    </h2>
                    <ul class="divide-y divide-gray-100">
                        @foreach ($order->payments->sortByDesc('id') as $payment)
                            <li class="flex flex-wrap items-center justify-between gap-2 py-3 first:pt-0 last:pb-0">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $payment->gateway_order_id }}</p>
                                    <p class="text-xs text-gray-500">
                                        @if ($payment->payment_type)
                                            {{ str_replace('_', ' ', $payment->payment_type) }} &middot;
                                        @endif
                                        {{ $payment->paid_at
                                            ? 'Dibayar ' . $payment->paid_at->format('d M Y H:i')
                                            : 'Dibuat ' . $payment->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <span class="badge {{ \App\Support\PaymentStatus::badge($payment->status) }}">
                                    {{ \App\Support\PaymentStatus::label($payment->status) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- Riwayat status --}}
            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="mb-4 flex items-center gap-2 font-bold text-gray-900">
                    <x-icon name="clipboard" class="h-5 w-5 text-brand-600" /> Riwayat Status
                </h2>
                <ol class="space-y-4 border-s-2 border-gray-100 ps-5 text-sm">
                    @foreach ($order->histories->reverse() as $history)
                        <li class="relative">
                            <span class="absolute -start-[1.72rem] top-1.5 h-3 w-3 rounded-full {{ $loop->first ? 'bg-brand-600 ring-4 ring-brand-100' : 'bg-gray-300' }}"></span>
                            <p class="font-semibold text-gray-900">{{ \App\Support\OrderStatus::label($history->status) }}</p>
                            @if ($history->note)
                                <p class="text-gray-600">{{ $history->note }}</p>
                            @endif
                            <p class="text-xs text-gray-400">{{ $history->created_at?->format('d M Y H:i') }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        {{-- Ringkasan biaya dan aksi --}}
        <aside>
            <div class="space-y-3 rounded-3xl border border-gray-100 bg-white p-6 text-sm shadow-xl shadow-gray-200/60 sm:p-8 lg:sticky lg:top-24">
                <h2 class="mb-2 text-lg font-bold text-gray-900">Rincian Biaya</h2>
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Ongkos kirim</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                @if ($order->discount_total > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Diskon</span>
                        <span class="font-semibold text-green-700">- Rp {{ number_format($order->discount_total, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                    <span class="text-base font-semibold text-gray-900">Total</span>
                    <span class="text-2xl font-bold text-brand-600">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>

                @if ($order->status === 'pending')
                    <a href="{{ route('payments.show', $order->order_code) }}"
                       class="!mt-6 flex h-14 w-full items-center justify-center rounded-xl bg-brand-600 px-6 text-base font-bold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98]">
                        Bayar sekarang
                    </a>

                    <form method="POST" action="{{ route('payments.check', $order->order_code) }}">
                        @csrf
                        <button class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:border-gray-900 hover:text-gray-900">
                            Cek status pembayaran
                        </button>
                    </form>

                    <form method="POST" action="{{ route('orders.cancel', $order->order_code) }}"
                          onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button class="w-full rounded-xl px-4 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50">
                            Batalkan pesanan
                        </button>
                    </form>
                @elseif ($order->status === 'shipped')
                    <form method="POST" action="{{ route('orders.receive', $order->order_code) }}"
                          onsubmit="return confirm('Pesanan sudah kamu terima dengan baik?')">
                        @csrf
                        <button class="!mt-6 flex h-14 w-full items-center justify-center rounded-xl bg-brand-600 px-6 text-base font-bold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98]">
                            Pesanan sudah diterima
                        </button>
                    </form>
                @endif
            </div>
        </aside>
    </div>

    {{-- Pembaruan otomatis selama pesanan menunggu pembayaran --}}
    @if ($order->status === 'pending')
        <script>
            (function () {
                const statusUrl = @json(route('payments.status', $order->order_code));
                const orderUrl = @json(route('orders.show', $order->order_code));
                const intervalMs = 5000;
                const maxChecks = 120; // sekitar 10 menit
                let checks = 0;
                let timer = null;

                async function check() {
                    if (document.hidden) return; // tidak memeriksa saat tab tidak terlihat

                    checks++;

                    try {
                        const res = await fetch(statusUrl, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin'
                        });

                        if (res.ok) {
                            const data = await res.json();

                            if (data.status !== 'pending') {
                                clearInterval(timer);
                                window.location.href = orderUrl + '?diperbarui=1';
                                return;
                            }
                        }
                    } catch (e) { /* abaikan; dicoba lagi pada giliran berikutnya */ }

                    if (checks >= maxChecks) clearInterval(timer);
                }

                timer = setInterval(check, intervalMs);
                // Begitu pembeli kembali ke tab ini (misalnya setelah membayar di tab lain), langsung periksa
                document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
            })();
        </script>
    @endif
@endsection
