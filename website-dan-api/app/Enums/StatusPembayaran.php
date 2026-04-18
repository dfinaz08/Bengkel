<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case MENUNGGU = 'menunggu';
    case BERHASIL = 'berhasil';
    case GAGAL = 'gagal';
    case KADALUWARSA = 'kadaluwarsa';
    case DIBATALKAN = 'dibatalkan';

    public static function getOptions()
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($case) => [
                $case->value => str($case->value)
                    ->replace('_', ' ')
                    ->title(),
            ])
            ->toArray();
    }
}
