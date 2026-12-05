@extends('layouts.app')
@section('title', 'Masuk - StyleShop')

@section('content')
<style>
    #email,
    #password {
        background-color: transparent !important;
        color: #fff;
    }

    #email:-webkit-autofill,
    #email:-webkit-autofill:hover,
    #email:-webkit-autofill:focus,
    #password:-webkit-autofill,
    #password:-webkit-autofill:hover,
    #password:-webkit-autofill:focus {
        -webkit-text-fill-color: #fff;
        -webkit-box-shadow: 0 0 0 1000px transparent inset;
        background-color: transparent !important;
        transition: background-color 9999s ease-out 0s;
    }
</style>

<section class="relative isolate min-h-screen overflow-hidden"
         style="background-image: url('/images/bg-dark.jpg'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 z-0 bg-slate-950/70" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-24 top-0 z-10 h-full w-56 -skew-x-12 bg-gradient-to-r from-red-700/45 to-transparent" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 top-0 z-10 h-full w-56 skew-x-12 bg-gradient-to-l from-brand-600/35 to-transparent" aria-hidden="true"></div>

    <div class="relative z-20 mx-auto grid min-h-screen w-full max-w-6xl items-center gap-10 px-4 py-12 sm:px-8 lg:grid-cols-2 lg:gap-16">
        <div class="hidden text-white lg:block">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-600 text-lg font-bold shadow-lg shadow-brand-600/30">S</span>
                <span class="text-xl font-bold tracking-tight">StyleShop</span>
            </a>

            <p class="mt-16 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-gray-200 backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                Gaya untuk setiap momen
            </p>
            <h1 class="mt-6 max-w-xl text-5xl font-bold leading-tight tracking-tight xl:text-6xl">
                Tampil percaya diri.
                <span class="text-red-400">Jadi diri sendiri.</span>
            </h1>
            <p class="mt-6 max-w-lg text-base leading-7 text-gray-300">
                Temukan pilihan fashion modern yang nyaman dipakai dan mudah dipadukan untuk keseharianmu.
            </p>
            <div class="mt-10 flex items-center gap-3 text-sm text-gray-300">
                <span class="h-px w-12 bg-red-500"></span>
                Koleksi pilihan, pengalaman belanja yang lebih personal.
            </div>
        </div>

        <div class="mx-auto w-full max-w-md">
            <div class="mb-7 text-center lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-lg font-bold text-white">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-sm">S</span>
                    StyleShop
                </a>
            </div>

            <div class="rounded-3xl border border-white/20 bg-white/[0.08] p-7 shadow-2xl backdrop-blur-2xl sm:p-10">
                <div class="mb-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-red-300">PLEASE LOG IN</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-white">Selamat datang kembali</h2>
                    <p class="mt-2 text-sm leading-6 text-gray-300">Masuk ke akunmu untuk melanjutkan belanja.</p>
                </div>

                <form action="{{ route('login.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-medium uppercase tracking-wider text-gray-300">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autocomplete="email" placeholder="nama@email.com"
                               class="mt-2 w-full border-0 border-b border-gray-400/50 !bg-transparent px-0 py-3 !text-white transition-colors placeholder-gray-400 focus:border-brand-500 focus:ring-0">
                        @error('email')
                            <p class="mt-2 text-sm text-red-300" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-medium uppercase tracking-wider text-gray-300">Password</label>
                        <input id="password" type="password" name="password" required
                               autocomplete="current-password" placeholder="Masukkan password"
                               class="mt-2 w-full border-0 border-b border-gray-400/50 !bg-transparent px-0 py-3 !text-white transition-colors placeholder-gray-400 focus:border-brand-500 focus:ring-0">
                        @error('password')
                            <p class="mt-2 text-sm text-red-300" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">
                        <label class="inline-flex items-center gap-2 text-gray-300">
                            <input type="checkbox" name="remember" value="1"
                                   class="rounded border-white/30 bg-transparent text-brand-600 focus:ring-brand-500">
                            Ingat saya
                        </label>
                        <a href="#" class="text-gray-300 transition hover:text-white">Lupa password?</a>
                    </div>

                    <button type="submit"
                            class="group flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 py-3.5 font-semibold text-white shadow-lg shadow-brand-900/30 transition-all hover:-translate-y-0.5 hover:bg-brand-700 hover:shadow-brand-600/30 focus:outline-none focus:ring-4 focus:ring-brand-500/30">
                        Masuk
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0-6-6m6 6-6 6"/>
                        </svg>
                    </button>
                </form>

                <p class="mt-8 border-t border-white/10 pt-6 text-center text-sm text-gray-300">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-white underline decoration-white/40 underline-offset-4 transition hover:text-red-300">
                        Daftar sekarang
                    </a>
                </p>
            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                Dengan masuk, kamu siap menemukan gaya favoritmu di StyleShop.
            </p>
        </div>
    </div>
</section>
@endsection
