<?php

namespace App\Filament\Clusters\Overviews\Resources\IbsnPrograms;

use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Pages\CreateIbsnPrograms;
use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Pages\EditIbsnPrograms;
use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Pages\ListIbsnPrograms;
use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Schemas\IbsnProgramsForm;
use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Tables\IbsnProgramsTable;
use App\Models\IbsnPrograms;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use App\Filament\Clusters\Overviews\OverviewsCluster;
use Faker\Provider\Base;

class IbsnProgramsResource extends BaseResource
{
    protected static ?string $model = IbsnPrograms::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;
    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $navigationLabel = 'Program Penerbitan';


    protected static ?string $recordTitleAttribute = 'ISBN';

    protected static ?string $pluralLabel = 'Program Penerbitan';

    protected static ?string $singularLabel = 'Program Penerbitan';

    protected static ?string $slug = 'isbn-programs';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return IbsnProgramsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IbsnProgramsTable::configure($table);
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
            'index' => ListIbsnPrograms::route('/'),
            'create' => CreateIbsnPrograms::route('/create'),
            'edit' => EditIbsnPrograms::route('/{record}/edit'),
        ];
    }
}
