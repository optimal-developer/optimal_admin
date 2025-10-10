<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages;

use App\Filament\Clusters\Overviews\Resources\PaymentMethods\PaymentMethodResource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListPaymentMethods extends ListRecords
{
    protected static string $resource = PaymentMethodResource::class;
    protected static ?string $pageTitle = 'Daftar Metode Pembayaran';
    protected static ?string $title = 'Daftar Metode Pembayaran';
    protected static ?string $slug = 'payment-methods';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Metode Pembayaran')->icon(Heroicon::PlusCircle)->color('primary'),
        ];
    }
}
