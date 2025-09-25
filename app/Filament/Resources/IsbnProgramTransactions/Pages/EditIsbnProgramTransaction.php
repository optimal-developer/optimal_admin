<?php

namespace App\Filament\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIsbnProgramTransaction extends EditRecord
{
    protected static string $resource = IsbnProgramTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
