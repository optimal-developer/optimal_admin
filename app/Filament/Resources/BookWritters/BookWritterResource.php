<?php

namespace App\Filament\Resources\BookWritters;

use App\Filament\Resources\BookWritters\Pages\CreateBookWritter;
use App\Filament\Resources\BookWritters\Pages\EditBookWritter;
use App\Filament\Resources\BookWritters\Pages\ListBookWritters;
use App\Filament\Resources\BookWritters\Schemas\BookWritterForm;
use App\Filament\Resources\BookWritters\Tables\BookWrittersTable;
use App\Models\BookWritter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookWritterResource extends Resource
{
    protected static ?string $model = BookWritter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Penulis';

    public static function form(Schema $schema): Schema
    {
        return BookWritterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookWrittersTable::configure($table);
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
            'index' => ListBookWritters::route('/'),
            'create' => CreateBookWritter::route('/create'),
            'edit' => EditBookWritter::route('/{record}/edit'),
        ];
    }
}
