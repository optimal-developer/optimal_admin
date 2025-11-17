<?php

namespace App\Filament\Resources\EventStatuses;

use App\Filament\Resources\EventStatuses\Pages\CreateEventStatus;
use App\Filament\Resources\EventStatuses\Pages\EditEventStatus;
use App\Filament\Resources\EventStatuses\Pages\ListEventStatuses;
use App\Filament\Resources\EventStatuses\Schemas\EventStatusForm;
use App\Filament\Resources\EventStatuses\Tables\EventStatusesTable;
use App\Models\EventStatus;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventStatusResource extends Resource
{
    protected static ?string $model = EventStatus::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Status Acara';
    protected static ?string $navigationLabel = 'Status Acara';
    protected static string|\UnitEnum|null $navigationGroup = 'Master Data Management';
    protected static ?string $navigationBadge = null;
    protected static ?string $navigationBadgeColor = 'primary';
    protected static ?string $slug = 'event-statuses';
    protected static ?string $pluralLabel = 'Status Acara';
    protected static ?string $singularLabel = 'Status Acara';
    protected static ?string $modelLabel = 'Status Acara';
    protected static ?string $pluralModelLabel = 'Status Acara';

    protected static ?int $navigationSort = 4;




    public static function form(Schema $schema): Schema
    {
        return EventStatusForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventStatusesTable::configure($table);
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
            'index' => ListEventStatuses::route('/'),
            'create' => CreateEventStatus::route('/create'),
            'edit' => EditEventStatus::route('/{record}/edit'),
        ];
    }
}
