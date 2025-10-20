<?php

namespace App\Filament\Clusters\Overviews\Resources\PackageTypes;

use App\Filament\Clusters\Overviews\Resources\PackageTypes\Pages\CreatePackageType;
use App\Filament\Clusters\Overviews\Resources\PackageTypes\Pages\EditPackageType;
use App\Filament\Clusters\Overviews\Resources\PackageTypes\Pages\ListPackageTypes;
use App\Filament\Clusters\Overviews\Resources\PackageTypes\Schemas\PackageTypeForm;
use App\Filament\Clusters\Overviews\Resources\PackageTypes\Tables\PackageTypesTable;
use App\Models\PackageType;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use App\Filament\Clusters\Overviews\OverviewsCluster;


class PackageTypeResource extends BaseResource
{
    protected static ?string $model = PackageType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $navigationLabel = 'Kategori Paket';

    protected static ?string $pluralLabel = 'Kategori Paket';

    protected static ?string $slug = 'package-types';

    protected static ?string $recordTitleAttribute = 'Kategori Paket';
    protected static ?int $navigationSort = 4;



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
