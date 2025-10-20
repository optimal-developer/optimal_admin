<?php

namespace App\Filament\Resources\IsbnMedia;

use App\Filament\Resources\IsbnMedia\Pages\CreateIsbnMedia;
use App\Filament\Resources\IsbnMedia\Pages\EditIsbnMedia;
use App\Filament\Resources\IsbnMedia\Pages\ListIsbnMedia;
use App\Filament\Resources\IsbnMedia\Schemas\IsbnMediaForm;
use App\Filament\Resources\IsbnMedia\Tables\IsbnMediaTable;
use App\Models\IsbnMedia;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IsbnMediaResource extends BaseResource
{
    protected static ?string $model = IsbnMedia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Media Penerbitan';
    protected static ?string $navigationLabel = 'Media Penerbitan';
    protected static ?string $pluralLabel = 'Media Penerbitan';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return IsbnMediaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IsbnMediaTable::configure($table);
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
            'index' => ListIsbnMedia::route('/'),
            'create' => CreateIsbnMedia::route('/create'),
            'edit' => EditIsbnMedia::route('/{record}/edit'),
        ];
    }
}
