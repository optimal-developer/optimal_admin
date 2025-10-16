<?php

namespace App\Filament\Resources\IsbnTypes\Pages;

use App\Filament\Resources\IsbnTypes\IsbnTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateIsbnType extends CreateRecord
{
    protected static string $resource = IsbnTypeResource::class;
}
