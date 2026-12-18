{{-- Variabel: $order, $payment (snap_token), $clientKey, $snapJsUrl.
     Halaman ini memuat Snap.js Midtrans dan membuka popup pembayaran.
     Kontrak: snap.pay(token) dipanggil dengan $payment->snap_token; setelah selesai/ditutup,
     arahkan pembeli ke route('orders.show', $order->order_code) (tambahkan ?cek=1 agar status
     langsung diperiksa ke Midtrans).
     Pembaruan otomatis: skrip kedua di bawah memanggil route('payments.status') tiap 5 detik dan
     memindahkan pembeli ke halaman pesanan begitu status tidak lagi "pending".
     Tampilan memakai id pay_btn pada tombol; skrip di bawah TIDAK diubah. --}}
@extends('shop.layout')

@section('title', 'Pembayaran ' . $order->order_code)

@section('content')
    <div class="mx-auto max-w-lg space-y-5 rounded-3xl border border-gray-100 bg-white p-8 text-center shadow-xl shadow-gray-200/60 sm:p-10">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-600/10 text-brand-600">
            <x-icon name="shield" class="h-7 w-7" />
        </span>

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Pembayaran</h1>
            <p class="mt-1 text-sm text-gray-500">Pesanan <span class="font-semibold text-gray-900">{{ $order->order_code }}</span></p>
        </div>

        <p class="text-4xl font-bold tracking-tight text-brand-600">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>

        <button id="pay_btn" type="button"
                class="flex h-14 w-full items-center justify-center rounded-xl bg-brand-600 px-6 text-base font-bold text-white shadow-lg shadow-brand-600/30 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-600/30 active:scale-[0.98]">
            Bayar sekarang
        </button>

        <p class="text-xs text-gray-500">
            Jendela pembayaran akan terbuka. Jika tertutup, klik tombol di atas untuk membukanya lagi.
        </p>

        <a href="{{ route('orders.show', $order->order_code) }}" class="inline-block text-sm font-medium text-gray-600 transition hover:text-brand-600">
            &larr; Kembali ke pesanan
        </a>
    </div>

    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        (function () {
            const token = @json($payment->snap_token);
            const orderUrl = @json(route('orders.show', $order->order_code));

            function pay() {
                window.snap.pay(token, {
                    onSuccess: function () { window.location.href = orderUrl + '?cek=1'; },
                    onPending: function () { window.location.href = orderUrl + '?cek=1'; },
                    onError:   function () { alert('Pembayaran gagal. Silakan coba lagi.'); },
                    onClose:   function () { /* tetap di halaman ini; tombol bisa diklik lagi */ }
                });
            }

            document.getElementById('pay_btn').addEventListener('click', pay);
            pay(); // buka popup otomatis saat halaman dimuat
        })();
    </script>

    {{-- Pembaruan otomatis: pindah ke halaman pesanan begitu pembayaran terdeteksi --}}
    <script>
        (function () {
            const statusUrl = @json(route('payments.status', $order->order_code));
            const orderUrl = @json(route('orders.show', $order->order_code));
            const intervalMs = 5000;
            const maxChecks = 120; // sekitar 10 menit
            let checks = 0;
            let timer = null;

            async function check() {
                if (document.hidden) return;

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
            document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
        })();
    </script>
@endsection
