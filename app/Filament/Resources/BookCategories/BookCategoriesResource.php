<?php

namespace App\Filament\Resources\BookCategories;

use App\Filament\Resources\BookCategories\Pages\CreateBookCategories;
use App\Filament\Resources\BookCategories\Pages\EditBookCategories;
use App\Filament\Resources\BookCategories\Pages\ListBookCategories;
use App\Filament\Resources\BookCategories\Schemas\BookCategoriesForm;
use App\Filament\Resources\BookCategories\Tables\BookCategoriesTable;
use App\Models\BookCategories;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookCategoriesResource extends BaseResource
{
    protected static ?string $model = BookCategories::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Kategori Pustaka';
    protected static ?string $navigationLabel = 'Kategori Pustaka';
    protected static ?string $pluralLabel = 'Kategori Pustaka';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return BookCategoriesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookCategoriesTable::configure($table);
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
            'index' => ListBookCategories::route('/'),
            'create' => CreateBookCategories::route('/create'),
            'edit' => EditBookCategories::route('/{record}/edit'),
        ];
    }
}
