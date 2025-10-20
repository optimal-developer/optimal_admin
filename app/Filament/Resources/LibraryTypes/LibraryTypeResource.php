<?php

namespace App\Filament\Resources\LibraryTypes;

use App\Filament\Resources\LibraryTypes\Pages\CreateLibraryType;
use App\Filament\Resources\LibraryTypes\Pages\EditLibraryType;
use App\Filament\Resources\LibraryTypes\Pages\ListLibraryTypes;
use App\Filament\Resources\LibraryTypes\Schemas\LibraryTypeForm;
use App\Filament\Resources\LibraryTypes\Tables\LibraryTypesTable;
use App\Models\LibraryType;
use BackedEnum;
use     App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LibraryTypeResource extends BaseResource
{
    protected static ?string $model = LibraryType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Jenis Pustaka';
    protected static ?string $navigationLabel = 'Jenis Pustaka';
    protected static ?string $pluralLabel = 'Jenis Pustaka';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return LibraryTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LibraryTypesTable::configure($table);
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
            'index' => ListLibraryTypes::route('/'),
            'create' => CreateLibraryType::route('/create'),
            'edit' => EditLibraryType::route('/{record}/edit'),
        ];
    }
}
