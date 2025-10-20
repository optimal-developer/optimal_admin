<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnBooks;

use App\Filament\Clusters\Overviews\OverviewsCluster;
use App\Filament\Clusters\Overviews\Resources\IsbnBooks\Pages\CreateIsbnBook;
use App\Filament\Clusters\Overviews\Resources\IsbnBooks\Pages\EditIsbnBook;
use App\Filament\Clusters\Overviews\Resources\IsbnBooks\Pages\ListIsbnBooks;
use App\Filament\Clusters\Overviews\Resources\IsbnBooks\Schemas\IsbnBookForm;
use App\Filament\Clusters\Overviews\Resources\IsbnBooks\Tables\IsbnBooksTable;
use App\Models\IsbnBook;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IsbnBookResource extends BaseResource
{
    protected static ?string $model = IsbnBook::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BookOpen;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $recordTitleAttribute = 'Buku ISBN';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Buku ISBN';
    protected static ?string $pageTitle = 'Buku ISBN';
    protected static ?string $navigationLabel = 'Buku ISBN';
    protected static ?string $pluralLabel = 'Buku ISBN';
    protected static ?string $singularLabel = 'Buku ISBN';
    protected static ?string $slug = 'isbn-books';





    public static function form(Schema $schema): Schema
    {
        return IsbnBookForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IsbnBooksTable::configure($table);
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
            'index' => ListIsbnBooks::route('/'),
            'create' => CreateIsbnBook::route('/create'),
            'edit' => EditIsbnBook::route('/{record}/edit'),
        ];
    }
}
