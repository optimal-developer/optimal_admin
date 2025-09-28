<?php

namespace App\Filament\Resources\PackageTypes;

use App\Filament\Resources\PackageTypes\Pages\CreatePackageType;
use App\Filament\Resources\PackageTypes\Pages\EditPackageType;
use App\Filament\Resources\PackageTypes\Pages\ListPackageTypes;
use App\Filament\Resources\PackageTypes\Schemas\PackageTypeForm;
use App\Filament\Resources\PackageTypes\Tables\PackageTypesTable;
use App\Models\PackageType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PackageTypeResource extends Resource
{
    protected static ?string $model = PackageType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?string $navigationLabel = 'Kategori Paket';

    protected static ?string $pluralLabel = 'Kategori Paket';

    protected static ?string $slug = 'package-types';

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $recordTitleAttribute = 'Kategori Paket';

    public static function form(Schema $schema): Schema
    {
        return PackageTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PackageTypesTable::configure($table);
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
            'index' => ListPackageTypes::route('/'),
            'create' => CreatePackageType::route('/create'),
            'edit' => EditPackageType::route('/{record}/edit'),
        ];
    }
}
