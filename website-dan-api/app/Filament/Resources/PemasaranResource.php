<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemasaranResource\Pages;
use App\Models\Pemasaran;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PemasaranResource extends Resource
{
    protected static ?string $model = Pemasaran::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'kelola-pengguna';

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
                    TextInput::make('nomor_telepon')
                        ->required()
                        ->tel(),
                ]),
            Section::make()
                ->columnSpan(1)
                ->schema([
                    FileUpload::make('foto')
                        ->image()
                        ->imageEditor()
                        ->directory('pemasaran'),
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
                ->searchable()
                ->sortable(),
            TextColumn::make('nomor_telepon')
                ->searchable()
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
            'index' => Pages\ListPemasarans::route('/'),
            'create' => Pages\CreatePemasaran::route('/create'),
            'edit' => Pages\EditPemasaran::route('/{record}/edit'),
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
