<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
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
