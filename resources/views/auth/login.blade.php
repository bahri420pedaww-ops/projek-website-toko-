<x-guest-layout>
    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-600">Masuk</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Selamat datang kembali</h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">Masuk ke akunmu untuk melanjutkan belanja.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-2" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4 text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 text-gray-600">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-brand-600 shadow-sm focus:ring-brand-600">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-gray-500 transition hover:text-brand-600">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-full !py-3.5">
            Masuk
            <x-icon name="arrow" class="h-4 w-4" />
        </button>
    </form>

    @if (Route::has('register'))
        <p class="mt-8 border-t border-gray-100 pt-6 text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-brand-600 transition hover:text-brand-700">Daftar sekarang</a>
        </p>
    @endif
</x-guest-layout>
