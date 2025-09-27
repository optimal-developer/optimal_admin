<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateIsbnProgramTransaction extends CreateRecord
{
    protected static string $resource = IsbnProgramTransactionResource::class;
}
