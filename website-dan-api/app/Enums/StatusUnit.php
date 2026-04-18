<?php

namespace App\Enums;

enum StatusUnit: string
{
    case TERSEDIA = 'tersedia';
    case TERBOOKING = 'terbooking';
    case TERJUAL = 'terjual';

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
