<?php

namespace App\Filament\Resources\IsbnTypes;

use App\Filament\Resources\IsbnTypes\Pages\CreateIsbnType;
use App\Filament\Resources\IsbnTypes\Pages\EditIsbnType;
use App\Filament\Resources\IsbnTypes\Pages\ListIsbnTypes;
use App\Filament\Resources\IsbnTypes\Schemas\IsbnTypeForm;
use App\Filament\Resources\IsbnTypes\Tables\IsbnTypesTable;
use App\Models\IsbnType;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IsbnTypeResource extends BaseResource
{
    protected static ?string $model = IsbnType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Jenis Permohonan ISBN';
    protected static ?string $navigationLabel = 'Jenis Permohonan ISBN';
    protected static ?string $pluralLabel = 'Jenis Permohonan ISBN';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return IsbnTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IsbnTypesTable::configure($table);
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
            'index' => ListIsbnTypes::route('/'),
            'create' => CreateIsbnType::route('/create'),
            'edit' => EditIsbnType::route('/{record}/edit'),
        ];
    }
}
