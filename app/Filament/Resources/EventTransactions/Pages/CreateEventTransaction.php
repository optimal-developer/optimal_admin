<?php

namespace App\Filament\Resources\EventTransactions\Pages;

use App\Filament\Resources\EventTransactions\EventTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEventTransaction extends CreateRecord
{
    protected static string $resource = EventTransactionResource::class;
}
