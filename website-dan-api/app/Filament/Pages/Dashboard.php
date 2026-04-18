<?php

namespace App\Filament\Pages;

use App\Filament\Widgets;

class Dashboard extends \Filament\Pages\Dashboard
{
    public function getWidgets(): array
    {
        return [
            Widgets\AccountWidget::class,
            Widgets\StatistikPerumahan::class,
            Widgets\StatistikPengguna::class,
            Widgets\StatistikBooking::class,
            Widgets\DaftarBookingTerbaru::class,
        ];
    }
}
