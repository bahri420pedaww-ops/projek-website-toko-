@extends('layouts.admin')
@section('title', 'Kritik & Saran - Admin StyleShop')
@section('page-heading', 'Kritik & Saran')

@section('content')
<div class="mx-auto max-w-7xl">
    <div class="mb-6">
        <p class="text-sm text-slate-500">Baca dan kelola pesan dari pembeli.</p>
        <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Pesan Masuk</h2>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Nama Pembeli</th>
                        <th class="px-5 py-4 font-semibold">Subject</th>
                        <th class="px-5 py-4 font-semibold">Pesan</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($feedbacks as $feedback)
                        <tr class="align-top hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-5 font-medium text-slate-800">
                                {{ $feedback->user?->name ?? 'Pelanggan' }}
                            </td>
                            <td class="max-w-xs px-5 py-5 font-semibold text-slate-900">
                                {{ $feedback->subject }}
                            </td>
                            <td class="max-w-lg whitespace-pre-line px-5 py-5 text-slate-600">
                                {{ $feedback->message }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-5 text-slate-500">
                                {{ $feedback->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-5">
                                @if ($feedback->status === 'unread')
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Belum dibaca</span>
                                @else
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Sudah dibaca</span>
                                @endif
                            </td>
                            <td class="px-5 py-5">
                                @if ($feedback->status === 'unread')
                                    <form action="{{ route('admin.feedbacks.update', $feedback->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="whitespace-nowrap rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700">
                                            Tandai dibaca
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center text-slate-500">Belum ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($feedbacks->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">{{ $feedbacks->links() }}</div>
        @endif
    </div>
</div>
@endsection
