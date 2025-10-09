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
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentMethodResource extends Resource
{
    protected static ?string $model = PaymentMethod::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $recordTitleAttribute = 'Metode Pembayaran';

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
