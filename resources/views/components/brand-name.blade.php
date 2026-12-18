{{-- Nama toko dua warna (kata pertama merah, sisanya gelap), seperti logo StyleShop.
     Namanya diambil dari config('shop.name'), jadi tetap mengikuti SHOP_NAME di .env.
     Pemakaian: <x-brand-name class="text-2xl font-bold" /> --}}
@php
    $parts = explode(' ', trim(config('shop.name', config('app.name'))), 2);
@endphp
<span {{ $attributes }}><span class="text-brand-600">{{ $parts[0] }}</span>@if (! empty($parts[1]))<span class="text-gray-800"> {{ $parts[1] }}</span>@endif</span>
