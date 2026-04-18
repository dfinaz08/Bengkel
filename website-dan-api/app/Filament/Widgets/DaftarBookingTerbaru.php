<?php

namespace App\Filament\Widgets;

use App\Enums\StatusBooking;
use App\Models\Booking;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class DaftarBookingTerbaru extends BaseWidget
{
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('pelanggan.user.name')
                    ->sortable(),
                TextColumn::make('unit.nama')
                    ->sortable(),
                BadgeColumn::make('status')
                    ->formatStateUsing(fn($state) => str($state->value)
                        ->replace('_', ' ')
                        ->title())
                    ->description(fn($record) => $record->status === StatusBooking::MENUNGGU_PEMBAYARAN
                        ? 'Tenggat: ' . $record->batas_pembayaran->format('d F Y H:m:s')
                        : null)
                    ->sortable(),
            ])
            ->paginated(false)
            ->recordUrl(route('filament.admin.resources.bookings.index'));
    }
}
