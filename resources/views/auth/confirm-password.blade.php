<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-600">Area aman</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">Konfirmasi password</h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">
            Ini area aman. Konfirmasi passwordmu sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-2" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="btn btn-primary w-full !py-3.5">Konfirmasi</button>
    </form>
</x-guest-layout>
