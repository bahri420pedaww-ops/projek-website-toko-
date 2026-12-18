<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-600">Verifikasi email</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Cek emailmu</h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">
            Terima kasih sudah mendaftar! Sebelum mulai, verifikasi alamat emailmu lewat tautan yang baru kami kirim.
            Kalau belum menerimanya, kami bisa kirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            Tautan verifikasi baru sudah dikirim ke alamat email yang kamu daftarkan.
        </div>
    @endif

    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Kirim ulang email verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-gray-500 transition hover:text-brand-600">Keluar</button>
        </form>
    </div>
</x-guest-layout>
