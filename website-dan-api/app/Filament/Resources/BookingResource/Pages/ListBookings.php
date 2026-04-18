<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\Enums\MetodePelunasan;
use App\Enums\StatusBooking;
use App\Filament\Resources\BookingResource;
use App\Models\Booking;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use Filament\Support\Colors\Color;
use Illuminate\Database\Eloquent\Builder;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'Semua' => Tab::make(),
            'Tunai' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('metode_pelunasan', MetodePelunasan::TUNAI)),
            'Kredit' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('metode_pelunasan', MetodePelunasan::KREDIT)),
            'Proses Kredit' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', StatusBooking::PROSES_KREDIT))
                ->badge(fn() => Booking::where('status', StatusBooking::PROSES_KREDIT)->count()),
            'Akad' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', StatusBooking::AKAD))
                ->badge(fn() => Booking::where('status', StatusBooking::AKAD)->count())
                ->badgeColor(Color::Indigo),
            'Gagal Akad' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', StatusBooking::GAGAL_AKAD))
                ->badge(fn() => Booking::where('status', StatusBooking::GAGAL_AKAD)->count())
                ->badgeColor(Color::Red),
            'Selesai' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', StatusBooking::SELESAI))
                ->badge(fn() => Booking::where('status', StatusBooking::SELESAI)->count())
                ->badgeColor(Color::Green),
            'Kadaluwarsa' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', StatusBooking::KADALUWARSA))
                ->badge(fn() => Booking::where('status', StatusBooking::KADALUWARSA)->count())
                ->badgeColor(Color::Gray),
            'Dibatalkan' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', StatusBooking::DIBATALKAN))
                ->badge(fn() => Booking::where('status', StatusBooking::DIBATALKAN)->count())
                ->badgeColor(Color::Red),
        ];
    }
}
