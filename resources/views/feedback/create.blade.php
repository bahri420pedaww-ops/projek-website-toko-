@extends('layouts.app')
@section('title', 'Bantuan - StyleShop')

@section('content')
<section class="relative overflow-hidden" style="background-image: url('/images/bg-dark.jpg'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
    <div class="relative z-10 mx-auto max-w-6xl px-4 py-10 md:py-14">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-500">Pusat Bantuan</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-white md:text-4xl">Kritik &amp; Saran</h1>
        <p class="mt-2 text-gray-300">Ada pertanyaan atau masukan? Kami siap mendengarkan.</p>
    </div>
</section>

<section class="mx-auto max-w-3xl px-4 py-8 md:py-12">
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-lg shadow-gray-200/50 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900">Kirim Pesan</h2>
        <p class="mt-1 text-sm text-gray-500">Ceritakan kebutuhan atau masukanmu kepada tim StyleShop.</p>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <p class="font-semibold">Periksa kembali pesanmu.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('feedback.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="subject" class="block text-sm font-semibold text-gray-700">Subject</label>
                <input id="subject" type="text" name="subject" value="{{ old('subject') }}"
                       required maxlength="255"
                       class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
                @error('subject')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-semibold text-gray-700">Pesan</label>
                <textarea id="message" name="message" rows="7" required maxlength="5000"
                          class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-100">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-100 sm:w-auto">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>
@endsection
