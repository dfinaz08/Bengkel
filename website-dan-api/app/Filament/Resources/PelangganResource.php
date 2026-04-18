<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PelangganResource\Pages;
use App\Models\Pelanggan;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PelangganResource extends Resource
{
    protected static ?string $model = Pelanggan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'kelola-pengguna';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('terverifikasi', false)->count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah pelanggan belum terverifikasi';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(self::getTableColumns())
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\MultiSelectFilter::make('terverfikasi')
                    ->options([
                        true => 'Terverifikasi',
                        false => 'Belum Terverifikasi',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('terverifikasi')
                    ->color(fn($record) => $record->terverifikasi ? Color::Red : Color::Amber)
                    ->label(fn($record) => $record->terverifikasi ? 'Batalkan Verifikasi' : 'Verifikasi')
                    ->icon(fn($record) => $record->terverifikasi ? 'heroicon-o-shield-exclamation' : 'heroicon-o-shield-check')
                    ->requiresConfirmation()
                    ->modalHeading(fn($record) => $record->terverifikasi ? 'Batalkan Verifikasi' : 'Verifikasi')
                    ->modalSubheading(fn($record) => "Apakah Anda yakin untuk " . ($record->terverifikasi ? 'membatalkan verifikasi' : 'memverifikasi') . " {$record->user->name}?")
                    ->action(function ($record) {
                        $record->update(['terverifikasi' => !$record->terverifikasi]);

                        Notification::make()
                            ->title($record->terverifikasi ? 'Verifikasi pelanggan berhasil' : 'Pembatalan verifikasi berhasil')
                            ->success()
                            ->send();
                    }),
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
            TextColumn::make('user.name')
                ->searchable()
                ->sortable(),
            TextColumn::make('alamat')
                ->limit(25)
                ->toggleable(),
            TextColumn::make('nomor_telepon')
                ->label('Nomor Telepon & Email')
                ->description(fn($record) => $record->user->email)
                ->searchable()
                ->toggleable(),
            BadgeColumn::make('terverifikasi')
                ->formatStateUsing(fn($state) => $state ? 'Terverifikasi' : 'Belum Terverifikasi')
                ->color(fn($state) => $state ? Color::Amber : Color::Red)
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
            'index' => Pages\ListPelanggans::route('/'),
            // 'create' => Pages\CreatePelanggan::route('/create'),
            'edit' => Pages\EditPelanggan::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->latest();
    }
}
