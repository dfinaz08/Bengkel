<?php

namespace App\Filament\Widgets;

use App\Models\Blok;
use App\Models\Tipe;
use App\Models\Unit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikPerumahan extends BaseWidget
{
    protected ?string $heading = 'Statistik Perumahan';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Tipe', Tipe::count())
                ->url(route('filament.admin.resources.tipes.index')),
            Stat::make('Total Blok', Blok::count())
                ->url(route('filament.admin.resources.bloks.index')),
            Stat::make('Total Unit', Unit::count())
                ->url(route('filament.admin.resources.units.index')),
        ];
    }
}
