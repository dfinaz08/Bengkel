<?php

namespace App\Filament\Resources;

use App\Enums\MetodePelunasan;
use App\Enums\StatusBooking;
use App\Enums\StatusUnit;
use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'kelola-transaksi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // 
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(self::getTableColumns())
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\MultiSelectFilter::make('metode_pelunasan')
                    ->options(MetodePelunasan::getOptions()),
                Tables\Filters\MultiSelectFilter::make('status')
                    ->options(StatusBooking::getOptions()),
            ])
            ->actions([
                self::aksiTandaiSelesai(),
                self::aksiProsesKredit(),
                self::aksiTandaiAkad(),
                self::aksiTandaiGagalAkad(),
                self::aksiTandaiDibatalkan(),
                // Tables\Actions\ViewAction::make()
                //     ->label('Lihat Detail'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getTableColumns()
    {
        return [
            TextColumn::make('pelanggan.user.name')
                ->searchable()
                ->sortable(),
            TextColumn::make('unit.nama')
                ->searchable()
                ->sortable(),
            TextColumn::make('biaya')
                ->money('IDR')
                ->sortable()
                ->toggleable(),
            TextColumn::make('metode_pelunasan')
                ->formatStateUsing(fn($state) => str($state->value)->title())
                ->sortable()
                ->toggleable(),
            BadgeColumn::make('status')
                ->formatStateUsing(fn($state) => str($state->value)
                    ->replace('_', ' ')
                    ->title())
                ->description(fn($record) => $record->status === StatusBooking::MENUNGGU_PEMBAYARAN
                    ? 'Tenggat: ' . $record->batas_pembayaran->translatedFormat('l, j F Y H:i')
                    : null)
                ->sortable()
                ->toggleable(),
        ];
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            // 'create' => Pages\CreateBooking::route('/create'),
            // 'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->orderByRawStatus()
            ->latest();
    }

    private static function aksiTandaiSelesai()
    {
        return Action::make('tandaiSelesai')
            ->label('Tandai Selesai')
            ->icon('heroicon-o-check-circle')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Booking')
            ->modalSubheading(fn($record) => "Apakah Anda yakin ingin menandai {$record->unit->nama} sebagai SELESAI?")
            ->action(function ($record) {
                $record->update(['status' => StatusBooking::SELESAI]);
                $record->unit()->update(['status' => StatusUnit::TERJUAL]);
            })
            ->visible(function ($record) {
                $isTunaiTerbayar = $record->status === StatusBooking::TERBAYAR
                    && $record->metode_pelunasan === MetodePelunasan::TUNAI;

                $isAkad = $record->status === StatusBooking::AKAD;

                return $isTunaiTerbayar || $isAkad;
            });
    }

    private static function aksiProsesKredit()
    {
        return Action::make('prosesKredit')
            ->label('Proses Kredit')
            ->icon('heroicon-o-check-circle')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Booking')
            ->modalSubheading(fn($record) => "Apakah Anda yakin akan MEMPROSES KREDIT untuk {$record->unit->nama}?")
            ->action(fn($record) => $record->update(['status' => StatusBooking::PROSES_KREDIT]))
            ->visible(fn($record) => $record->metode_pelunasan === MetodePelunasan::KREDIT && $record->status === StatusBooking::TERBAYAR);
    }

    private static function aksiTandaiAkad()
    {
        return Action::make('tandaiAkad')
            ->label('Tandai Akad')
            ->icon('heroicon-o-check-circle')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Booking')
            ->modalSubheading(fn($record) => "Apakah Anda yakin ingin menandai {$record->unit->nama} sebagai AKAD?")
            ->action(fn($record) => $record->update(['status' => StatusBooking::AKAD]))
            ->visible(fn($record) => $record->status === StatusBooking::PROSES_KREDIT);
    }

    private static function aksiTandaiGagalAkad()
    {
        return Action::make('tandaiGagalAkad')
            ->color(Color::Red)
            ->label('Tandai Gagal Akad')
            ->icon('heroicon-o-no-symbol')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Booking')
            ->modalSubHeading(fn($record) => "Apakah Anda yakin ingin menamdai {$record->unit->nama} sebagai GAGAL AKAD?")
            ->action(function ($record) {
                $record->update(['status' => StatusBooking::GAGAL_AKAD]);
                $record->unit()->update(['status' => StatusUnit::TERSEDIA]);
            })
            ->visible(fn($record) => $record->status === StatusBooking::PROSES_KREDIT);
    }

    private static function aksiTandaiDibatalkan()
    {
        return Action::make('tandaiDibatalkan')
            ->color(Color::Red)
            ->label('Tandai Dibatalkan')
            ->icon('heroicon-o-no-symbol')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Booking')
            ->modalSubHeading(fn($record) => "Apakah Anda yakin ingin menandai {$record->unit->nama} sebagai DIBATALKAN?")
            ->action(function ($record) {
                $record->update(['status' => StatusBooking::DIBATALKAN]);
                $record->unit()->update(['status' => StatusUnit::TERSEDIA]);
            })
            ->visible(fn($record) => $record->status === StatusBooking::AKAD);
    }
}
