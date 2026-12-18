{{-- Pesan dari backend: session 'success', 'warning', 'error' --}}
@foreach ([
    'success' => 'border-green-200 bg-green-50 text-green-700',
    'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
    'error'   => 'border-red-200 bg-red-50 text-red-700',
] as $type => $classes)
    @if (session($type))
        <div role="{{ $type === 'error' ? 'alert' : 'status' }}"
             class="mb-6 rounded-xl border px-4 py-3 text-sm font-medium {{ $classes }}">
            {{ session($type) }}
        </div>
    @endif
@endforeach
