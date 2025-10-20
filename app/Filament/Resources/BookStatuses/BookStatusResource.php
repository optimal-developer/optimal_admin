<?php

namespace App\Filament\Resources\BookStatuses;

use App\Filament\Resources\BookStatuses\Pages\CreateBookStatus;
use App\Filament\Resources\BookStatuses\Pages\EditBookStatus;
use App\Filament\Resources\BookStatuses\Pages\ListBookStatuses;
use App\Filament\Resources\BookStatuses\Schemas\BookStatusForm;
use App\Filament\Resources\BookStatuses\Tables\BookStatusesTable;
use App\Models\BookStatus;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookStatusResource extends BaseResource
{
    protected static ?string $model = BookStatus::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Status Buku';
    protected static ?string $navigationLabel = 'Status Buku';
    protected static ?string $pluralLabel = 'Status Buku';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return BookStatusForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookStatusesTable::configure($table);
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
            'index' => ListBookStatuses::route('/'),
            'create' => CreateBookStatus::route('/create'),
            'edit' => EditBookStatus::route('/{record}/edit'),
        ];
    }
}
