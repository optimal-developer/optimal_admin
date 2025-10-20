<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages;

use App\Filament\Clusters\Overviews\OverviewsCluster;
use App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages\CreateProgramPackages;
use App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages\EditProgramPackages;
use App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages\ListProgramPackages;
use App\Filament\Clusters\Overviews\Resources\ProgramPackages\Schemas\ProgramPackagesForm;
use App\Filament\Clusters\Overviews\Resources\ProgramPackages\Tables\ProgramPackagesTable;
use App\Models\Packages;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProgramPackagesResource extends BaseResource
{
    protected static ?string $model = Packages::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $title = 'Program Paket Pembelian';

    protected static ?string $pageTitle = 'Program Paket Pembelian';

    protected static ?string $navigationLabel = 'Pengaturan Paket';

    protected static ?string $pluralLabel = 'Pengaturan Paket';

    protected static ?string $singularLabel = 'Pengaturan Paket';

    protected static ?string $slug = 'packages';

    protected static ?string $recordTitleAttribute = 'Program Paket Pembelian';

    protected static ?int $navigationSort = 9;

    public static function form(Schema $schema): Schema
    {
        return ProgramPackagesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramPackagesTable::configure($table);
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
            'index' => ListProgramPackages::route('/'),
            'create' => CreateProgramPackages::route('/create'),
            'edit' => EditProgramPackages::route('/{record}/edit'),
        ];
    }
}
