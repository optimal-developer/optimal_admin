<?php

namespace App\Filament\Resources\GroupReadings;

use App\Filament\Resources\GroupReadings\Pages\CreateGroupReading;
use App\Filament\Resources\GroupReadings\Pages\EditGroupReading;
use App\Filament\Resources\GroupReadings\Pages\ListGroupReadings;
use App\Filament\Resources\GroupReadings\Schemas\GroupReadingForm;
use App\Filament\Resources\GroupReadings\Tables\GroupReadingsTable;
use App\Models\GroupReading;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GroupReadingResource extends BaseResource
{
    protected static ?string $model = GroupReading::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Kelompok Pembaca';
    protected static ?string $navigationLabel = 'Kelompok Pembaca';
    protected static ?string $pluralLabel = 'Kelompok Pembaca';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return GroupReadingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GroupReadingsTable::configure($table);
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
            'index' => ListGroupReadings::route('/'),
            'create' => CreateGroupReading::route('/create'),
            'edit' => EditGroupReading::route('/{record}/edit'),
        ];
    }
}
