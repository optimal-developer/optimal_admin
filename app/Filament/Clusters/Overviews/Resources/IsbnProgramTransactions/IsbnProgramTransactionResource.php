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
use App\Filament\Pages\Dashboard;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IsbnProgramTransactionResource extends BaseResource
{
    protected static ?string $model = IsbnProgramTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static ?string $title = 'Dashboard';
    protected static ?string $pageTitle = 'Dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $pluralLabel = 'Dashboard';
    protected static ?string $singularLabel = 'Dashboard';
    protected static ?string $recordTitleAttribute = 'transaction_code';
    protected static ?string $slug = 'dashboard';
    protected static ?int $navigationSort = 1;
        // protected static bool $shouldRegisterNavigation = false;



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
            ProgramOverview::class,
            Dashboard::class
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
