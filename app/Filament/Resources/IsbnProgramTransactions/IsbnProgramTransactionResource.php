<?php

namespace App\Filament\Resources\IsbnProgramTransactions;

use App\Filament\Resources\IsbnProgramTransactions\Pages\CreateIsbnProgramTransaction;
use App\Filament\Resources\IsbnProgramTransactions\Pages\EditIsbnProgramTransaction;
use App\Filament\Resources\IsbnProgramTransactions\Pages\ListIsbnProgramTransactions;
use App\Filament\Resources\IsbnProgramTransactions\Schemas\IsbnProgramTransactionForm;
use App\Filament\Resources\IsbnProgramTransactions\Tables\IsbnProgramTransactionsTable;
use App\Models\IsbnProgramTransaction;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IsbnProgramTransactionResource extends Resource
{
    protected static ?string $model = IsbnProgramTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Square3Stack3d;
    protected static ?string $navigationLabel = 'Overviews';
    protected static ?string $pluralLabel = 'Overviews';
    protected static ?string $singularLabel = 'Overview';

    protected static string|UnitEnum|null $navigationGroup = 'ISBN Management';

    protected static ?string $recordTitleAttribute = 'Overviews';

    public static function form(Schema $schema): Schema
    {
        return IsbnProgramTransactionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IsbnProgramTransactionsTable::configure($table);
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
            'index' => ListIsbnProgramTransactions::route('/'),
            'create' => CreateIsbnProgramTransaction::route('/create'),
            'edit' => EditIsbnProgramTransaction::route('/{record}/edit'),
        ];
    }
}
