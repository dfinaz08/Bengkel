<?php

namespace App\Filament\Widgets;

use App\Models\Pelanggan;
use App\Models\Pemasaran;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikPengguna extends BaseWidget
{
    protected ?string $heading = 'Statistik Pengguna';

    public function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Pemasaran', Pemasaran::count())
                ->url(route('filament.admin.resources.pemasarans.index')),
            Stat::make('Total Pelanggan', Pelanggan::count())
                ->url(route('filament.admin.resources.pelanggans.index')),
        ];
    }
}
