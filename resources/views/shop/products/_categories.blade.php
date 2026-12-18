{{-- Variabel: $categories (dengan children), $selectedCategory --}}
@php
    $base = request()->except(['page', 'kategori']);
    $item = fn ($active) => $active
        ? 'block rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white shadow-sm'
        : 'block rounded-lg bg-white px-4 py-2 text-sm text-gray-700 transition hover:bg-brand-50 hover:text-brand-600';
@endphp
<ul class="space-y-2">
    <li><a href="{{ route('shop.products.index', $base) }}" class="{{ $item(! $selectedCategory) }}">Semua</a></li>
    @foreach ($categories as $category)
        <li>
            <a href="{{ route('shop.products.index', array_merge($base, ['kategori' => $category->slug])) }}"
               class="{{ $item($selectedCategory?->id === $category->id) }}">{{ $category->name }}</a>
            @if ($category->children->isNotEmpty())
                <ul class="ms-4 mt-2 space-y-2 border-s border-gray-200 ps-3">
                    @foreach ($category->children as $child)
                        <li>
                            <a href="{{ route('shop.products.index', array_merge($base, ['kategori' => $child->slug])) }}"
                               class="{{ $item($selectedCategory?->id === $child->id) }}">{{ $child->name }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
