<?php

namespace App\Filament\Resources\LibraryTypes\Pages;

use App\Filament\Resources\LibraryTypes\LibraryTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLibraryType extends CreateRecord
{
    protected static string $resource = LibraryTypeResource::class;
}
