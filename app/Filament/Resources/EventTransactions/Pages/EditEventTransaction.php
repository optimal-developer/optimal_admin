<?php

namespace App\Filament\Resources\EventTransactions\Pages;

use App\Filament\Resources\EventTransactions\EventTransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEventTransaction extends EditRecord
{
    protected static string $resource = EventTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
