<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-600">Lupa password</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Atur ulang password</h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">
            Masukkan alamat emailmu. Kami akan mengirim tautan untuk membuat password baru.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="btn btn-primary w-full !py-3.5">Kirim tautan atur ulang</button>
    </form>

    <p class="mt-8 border-t border-gray-100 pt-6 text-center text-sm text-gray-500">
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 transition hover:text-brand-700">&larr; Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>
