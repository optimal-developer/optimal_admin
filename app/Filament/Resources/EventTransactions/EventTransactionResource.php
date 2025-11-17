<?php

namespace App\Filament\Resources\EventTransactions;

use App\Filament\Resources\EventTransactions\Pages\CreateEventTransaction;
use App\Filament\Resources\EventTransactions\Pages\EditEventTransaction;
use App\Filament\Resources\EventTransactions\Pages\ListEventTransactions;
use App\Filament\Resources\EventTransactions\Schemas\EventTransactionForm;
use App\Filament\Resources\EventTransactions\Tables\EventTransactionsTable;
use App\Models\EventTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventTransactionResource extends Resource
{
    protected static ?string $model = EventTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Pendaftaran Acara';

    protected static ?string $navigationLabel = 'Pendaftaran Acara';
    protected static ?string $navigationBadge = null;
    protected static ?string $navigationBadgeColor = 'primary';
    protected static ?string $slug = 'event-transactions';
    protected static ?string $modelLabel = 'Pendaftaran Acara';
    protected static ?string $pluralModelLabel = 'Pendaftaran Acara';
    protected static ?string $pluralModelLabelPlural = 'Pendaftaran Acara';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return EventTransactionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventTransactionsTable::configure($table);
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
            'index' => ListEventTransactions::route('/'),
            'create' => CreateEventTransaction::route('/create'),
            'edit' => EditEventTransaction::route('/{record}/edit'),
        ];
    }
}
