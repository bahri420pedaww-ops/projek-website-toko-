<?php

namespace App\Support;

/** Label dan warna status pembayaran (kolom payments.status). */
class PaymentStatus
{
    public const LABELS = [
        'pending'    => 'Menunggu pembayaran',
        'settlement' => 'Berhasil',
        'expire'     => 'Kedaluwarsa',
        'cancel'     => 'Dibatalkan',
        'deny'       => 'Ditolak',
        'failed'     => 'Gagal',
    ];

    public const BADGES = [
        'pending'    => 'bg-amber-50 text-amber-800',
        'settlement' => 'bg-green-50 text-ok',
        'expire'     => 'bg-wash text-muted',
        'cancel'     => 'bg-wash text-muted',
        'deny'       => 'bg-red-50 text-danger',
        'failed'     => 'bg-red-50 text-danger',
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
