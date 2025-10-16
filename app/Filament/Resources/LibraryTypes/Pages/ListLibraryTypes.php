<?php

namespace App\Filament\Resources\LibraryTypes\Pages;

use App\Filament\Resources\LibraryTypes\LibraryTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLibraryTypes extends ListRecords
{
    protected static string $resource = LibraryTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
