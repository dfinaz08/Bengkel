<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TipeResource\Pages;
use App\Models\Tipe;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class TipeResource extends Resource
{
    protected static ?string $model = Tipe::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'kelola-perumahan';

    public static function form(Form $form): Form
    {
        return $form->schema(self::getFormComponents());
    }

    public static function getFormComponents()
    {
        return [
            Group::make([
                Section::make()
                    ->schema([
                        TextInput::make('nama')
                            ->required()
                            ->autofocus(),
                        Textarea::make('ringkasan')
                            ->required(),
                        TextInput::make('harga')
                            ->required()
                            ->numeric(),
                        TextInput::make('luas_bangunan')
                            ->required()
                            ->numeric(),
                        TextInput::make('luas_tanah')
                            ->required()
                            ->numeric(),
                    ]),
                Section::make()
                    ->schema([
                        Repeater::make('daftarFasilitas')
                            ->relationship('daftarFasilitas')
                            ->collapsible()
                            ->schema([
                                TextInput::make('nama')
                                    ->required()
                                    ->autofocus(),
                                Textarea::make('deskripsi'),
                                FileUpload::make('foto')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('fasilitas'),
                            ]),
                    ]),
            ]),
            Group::make([
                Section::make()
                    ->schema([
                        FileUpload::make('foto')
                            ->required()
                            ->image()
                            ->imageEditor()
                            ->directory('tipe'),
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
                                    ->directory('galeri-tipe'),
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
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
                ->label('Nama & Ringkasan')
                ->description(fn($record) => Str::limit($record->ringkasan, 50))
                ->searchable()
                ->sortable(),
            TextColumn::make('harga')
                ->money('IDR')
                ->sortable()
                ->toggleable(),
            TextColumn::make('luas_bangunan')
                ->numeric(2)
                ->toggleable(),
            TextColumn::make('luas_tanah')
                ->numeric(2)
                ->toggleable(),
            TextColumn::make('daftarFasilitas')
                ->label('Jumlah Fasilitas')
                ->formatStateUsing(fn($record) => $record->daftarFasilitas->count())
                ->sortable()
                ->toggleable()
                ->toggledHiddenByDefault(),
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
            'index' => Pages\ListTipes::route('/'),
            'create' => Pages\CreateTipe::route('/create'),
            'edit' => Pages\EditTipe::route('/{record}/edit'),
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
