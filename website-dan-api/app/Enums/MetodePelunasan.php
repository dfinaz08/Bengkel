<?php

namespace App\Enums;

enum MetodePelunasan: string
{
    case KREDIT = 'kredit';
    case TUNAI = 'tunai';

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
