<?php

namespace App\Filament\Resources\BookWritters\Pages;

use App\Filament\Resources\BookWritters\BookWritterResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBookWritter extends CreateRecord
{
    protected static string $resource = BookWritterResource::class;
}
