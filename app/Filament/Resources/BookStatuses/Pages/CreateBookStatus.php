<?php

namespace App\Filament\Resources\BookStatuses\Pages;

use App\Filament\Resources\BookStatuses\BookStatusResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBookStatus extends CreateRecord
{
    protected static string $resource = BookStatusResource::class;
}
