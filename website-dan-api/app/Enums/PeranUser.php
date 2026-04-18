<?php

namespace App\Enums;

enum PeranUser: string
{
    case ADMIN = 'admin';
    case PELANGGAN = 'pelanggan';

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
