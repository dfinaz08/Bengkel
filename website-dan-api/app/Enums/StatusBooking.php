<?php

namespace App\Enums;

enum StatusBooking: string
{
    case MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    case TERBAYAR = 'terbayar';
    case PROSES_KREDIT = 'proses_kredit';
    case AKAD = 'akad';
    case GAGAL_AKAD = 'gagal_akad';
    case SELESAI = 'selesai';
    case KADALUWARSA = 'kadaluwarsa';
    case DIBATALKAN = 'dibatalkan';

    public static function getOptions()
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [
                $case->value => str($case->value)
                    ->replace('_', ' ')
                    ->title(),
            ])
            ->toArray();
    }
}
