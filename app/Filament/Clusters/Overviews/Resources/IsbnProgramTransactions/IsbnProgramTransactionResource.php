<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions;

use App\Filament\Clusters\Overviews\OverviewsCluster;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages\CreateIsbnProgramTransaction;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages\EditIsbnProgramTransaction;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages\ListIsbnProgramTransactions;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Schemas\IsbnProgramTransactionForm;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Tables\IsbnProgramTransactionsTable;
use \App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets\ProgramOverview;
use App\Models\IsbnProgramTransaction;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IsbnProgramTransactionResource extends BaseResource
{
    protected static ?string $model = IsbnProgramTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $title = 'Isbn Program Transactions';
    protected static ?string $pageTitle = 'Isbn Program Transactions';
    protected static ?string $navigationLabel = 'Overviews';
    protected static ?string $pluralLabel = 'Overviews';
    protected static ?string $singularLabel = 'Overview';
    protected static ?string $recordTitleAttribute = 'Overviews';
    protected static ?string $slug = 'program-overviews';
    protected static ?int $navigationSort = 1;


    public static function form(Schema $schema): Schema
    {
        return IsbnProgramTransactionForm::configure($schema);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->with(['status', 'paymentMethod', 'member.institution', 'member.major']);
    }

    public static function table(Table $table): Table
    {
        return IsbnProgramTransactionsTable::configure($table);
    }

    public static function getWidgets(): array
    {
        return [
            ProgramOverview::class
        ];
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
