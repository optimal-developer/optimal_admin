<?php

namespace App\Filament\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIsbnProgramTransactions extends ListRecords
{
    protected static string $resource = IsbnProgramTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
