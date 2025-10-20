<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods;

use App\Filament\Clusters\Overviews\OverviewsCluster;
use App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages\CreatePaymentMethod;
use App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages\EditPaymentMethod;
use App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages\ListPaymentMethods;
use App\Filament\Clusters\Overviews\Resources\PaymentMethods\Schemas\PaymentMethodForm;
use App\Filament\Clusters\Overviews\Resources\PaymentMethods\Tables\PaymentMethodsTable;
use App\Models\PaymentMethod;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PaymentMethodResource extends BaseResource
{
    protected static ?string $model = PaymentMethod::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $recordTitleAttribute = 'Metode Pembayaran';
    protected static ?string $navigationLabel = 'Metode Pembayaran';
    protected static ?string $navigationBadge = null;
    protected static ?string $navigationBadgeColor = 'primary';

    protected static ?string $slug = 'payment-methods';
    protected static ?string $recordTitleFormat = 'Metode Pembayaran: {name}';
    protected static ?string $modelLabel = 'Metode Pembayaran';
    protected static ?string $pluralModelLabel = 'Metode Pembayaran';
    protected static ?string $pluralModelLabelPlural = 'Metode Pembayaran';

    protected static ?int $navigationSort = 5;


    public static function form(Schema $schema): Schema
    {
        return PaymentMethodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentMethodsTable::configure($table);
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
            'index' => ListPaymentMethods::route('/'),
            'create' => CreatePaymentMethod::route('/create'),
            'edit' => EditPaymentMethod::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
