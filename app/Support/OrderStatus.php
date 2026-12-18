<?php

namespace App\Support;

/**
 * Label dan warna status pesanan, supaya tampilan di semua halaman seragam.
 */
class OrderStatus
{
    public const LABELS = [
        'pending'    => 'Menunggu pembayaran',
        'paid'       => 'Sudah dibayar',
        'processing' => 'Diproses',
        'shipped'    => 'Dikirim',
        'completed'  => 'Selesai',
        'cancelled'  => 'Dibatalkan',
    ];

    public const BADGES = [
        'pending'    => 'bg-amber-50 text-amber-800',
        'paid'       => 'bg-sky-50 text-sky-800',
        'processing' => 'bg-wash text-ink',
        'shipped'    => 'bg-indigo-50 text-indigo-800',
        'completed'  => 'bg-green-50 text-ok',
        'cancelled'  => 'bg-red-50 text-danger',
    ];

    public static function label(string $status): string
    {
        return self::LABELS[$status] ?? ucfirst($status);
    }

    public static function badge(string $status): string
    {
        return self::BADGES[$status] ?? 'bg-wash text-ink';
    }
}
