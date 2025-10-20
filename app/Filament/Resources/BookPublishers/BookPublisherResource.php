<?php

namespace App\Filament\Resources\BookPublishers;

use App\Filament\Resources\BookPublishers\Pages\CreateBookPublisher;
use App\Filament\Resources\BookPublishers\Pages\EditBookPublisher;
use App\Filament\Resources\BookPublishers\Pages\ListBookPublishers;
use App\Filament\Resources\BookPublishers\Schemas\BookPublisherForm;
use App\Filament\Resources\BookPublishers\Tables\BookPublishersTable;
use App\Models\BookPublisher;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookPublisherResource extends BaseResource
{
    protected static ?string $model = BookPublisher::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Distributor/Penerbit';
    protected static ?string $navigationLabel = 'Distributor/Penerbit';
    protected static ?string $pluralLabel = 'Distributor/Penerbit';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return BookPublisherForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookPublishersTable::configure($table);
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
            'index' => ListBookPublishers::route('/'),
            'create' => CreateBookPublisher::route('/create'),
            'edit' => EditBookPublisher::route('/{record}/edit'),
        ];
    }
}
