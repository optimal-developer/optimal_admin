<?php

namespace App\Filament\Resources\Institutions;

use App\Filament\Resources\Institutions\Pages\CreateInstitution;
use App\Filament\Resources\Institutions\Pages\EditInstitution;
use App\Filament\Resources\Institutions\Pages\ListInstitutions;
use App\Filament\Resources\Institutions\Schemas\InstitutionForm;
use App\Filament\Resources\Institutions\Tables\InstitutionsTable;
use App\Filament\Resources\Majors\MajorResource;
use App\Models\Institution;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;

class InstitutionResource extends BaseResource
{
    protected static ?string $model = Institution::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice2;
    protected static ?string $recordTitleAttribute = 'Instansi';
    protected static ?string $navigationLabel = 'Instansi';
    protected static ?string $pluralLabel = 'Kampus/Instansi';
    protected static ?string $singularLabel = 'Kampus/Instansi';
    protected static ?string $slug = 'institutions';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';
    protected static ?int $navigationGroupSort = 9;
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationgroupIcon = 'heroicon-o-building-office-2';


    public static function form(Schema $schema): Schema
    {
        return InstitutionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InstitutionsTable::configure($table);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->with(['created_by_user', 'updated_by_user']);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getHeaderWidgets(): array
    {
        return [
            Tabs::make('Majors')
                ->schema([
                    MajorResource::getTabs(),
                ])
                ->icon(Heroicon::AcademicCap)
                ->label('Majors'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInstitutions::route('/'),
            'create' => CreateInstitution::route('/create'),
            'edit' => EditInstitution::route('/{record}/edit'),
        ];
    }
}
