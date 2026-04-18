<?php

namespace App\Filament\Resources;

use App\Enums\StatusUnit;
use App\Filament\Resources\UnitResource\Pages;
use App\Models\Unit;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'kelola-perumahan';

    public static function form(Form $form): Form
    {
        return $form->schema(self::getFormComponents());
    }

    public static function getFormComponents()
    {
        return [
            Section::make()
                ->columnSpan(1)
                ->schema([
                    TextInput::make('nama')
                        ->required()
                        ->autofocus(),
                    Select::make('status')
                        ->required()
                        ->options(StatusUnit::getOptions())
                        ->disabled(fn($record) => $record?->status ? $record->status !== StatusUnit::TERSEDIA : false),
                    Select::make('tipe_id')
                        ->required()
                        ->relationship('tipe', 'nama')
                        ->preload()
                        ->searchable()
                        ->createOptionForm(TipeResource::getFormComponents()),
                    Select::make('blok_id')
                        ->required()
                        ->relationship('blok', 'nama')
                        ->preload()
                        ->searchable()
                        ->createOptionForm(BlokResource::getFormComponents()),
                    Select::make('pemasaran_id')
                        ->required()
                        ->relationship('pemasaran', 'nama')
                        ->preload()
                        ->searchable()
                        ->createOptionForm(PemasaranResource::getFormComponents()),
                ]),
            Group::make([
                Section::make()
                    ->schema([
                        FileUpload::make('foto')
                            ->required()
                            ->image()
                            ->imageEditor()
                            ->directory('unit'),
                    ]),
                Section::make()
                    ->schema([
                        Repeater::make('daftarGaleri')
                            ->relationship('daftarGaleri')
                            ->collapsible()
                            ->schema([
                                TextInput::make('judul')
                                    ->required(),
                                Textarea::make('ringkasan'),
                                FileUpload::make('foto')
                                    ->required()
                                    ->image()
                                    ->imageEditor()
                                    ->directory('galeri-unit'),
                            ]),
                    ]),
            ]),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(self::getTableColumns())
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\MultiSelectFilter::make('status')
                    ->options(StatusUnit::getOptions()),
                Tables\Filters\MultiSelectFilter::make('tipe_id')
                    ->label('Tipe')
                    ->relationship('tipe', 'nama'),
                Tables\Filters\MultiSelectFilter::make('blok_id')
                    ->label('Blok')
                    ->relationship('blok', 'nama'),
                Tables\Filters\MultiSelectFilter::make('pemasaran_id')
                    ->label('Pemasaran')
                    ->relationship('pemasaran', 'nama'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn($record) => $record->status === StatusUnit::TERSEDIA),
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
            ImageColumn::make('foto')
                ->square()
                ->toggleable(),
            TextColumn::make('nama')
                ->searchable()
                ->sortable(),
            BadgeColumn::make('status')
                ->sortable()
                ->formatStateUsing(fn($state) => str($state->value)
                    ->replace('_', ' ')
                    ->title())
                ->toggleable(),
            TextColumn::make('tipe.nama')
                ->searchable()
                ->sortable()
                ->toggleable(),
            TextColumn::make('blok.nama')
                ->searchable()
                ->sortable()
                ->toggleable(),
            TextColumn::make('pemasaran.nama')
                ->description(fn($record) => $record->pemasaran->nomor_telepon)
                ->searchable()
                ->sortable()
                ->toggleable(),
            TextColumn::make('daftarGaleri')
                ->label('Jumlah Galeri')
                ->formatStateUsing(fn($record) => $record->daftarGaleri->count())
                ->sortable()
                ->toggleable()
                ->toggledHiddenByDefault(),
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
            'index' => Pages\ListUnits::route('/'),
            'create' => Pages\CreateUnit::route('/create'),
            'edit' => Pages\EditUnit::route('/{record}/edit'),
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
