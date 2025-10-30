<?php

namespace App\Filament\Resources\EventTransactions\Pages;

use App\Filament\Resources\EventTransactions\EventTransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventTransactions extends ListRecords
{
    protected static string $resource = EventTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
