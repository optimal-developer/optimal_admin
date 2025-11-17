<?php

namespace App\Filament\Resources\BookWriters;

use App\Filament\Resources\BookWriters\Pages\CreateBookWriter;
use App\Filament\Resources\BookWriters\Pages\EditBookWriter;
use App\Filament\Resources\BookWriters\Pages\ListBookWriters;
use App\Filament\Resources\BookWriters\Schemas\BookWriterForm;
use App\Filament\Resources\BookWriters\Tables\BookWritersTable;
use App\Models\BookWriter;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookWriterResource extends BaseResource
{
    protected static ?string $model = BookWriter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $navigationLabel = 'Penulis';
    protected static ?string $pluralLabel = 'Penulis';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return BookWriterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookWritersTable::configure($table);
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
            'index' => ListBookWriters::route('/'),
            'create' => CreateBookWriter::route('/create'),
            'edit' => EditBookWriter::route('/{record}/edit'),
        ];
    }
}
