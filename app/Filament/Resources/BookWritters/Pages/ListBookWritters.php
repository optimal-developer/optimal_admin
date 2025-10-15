<?php

namespace App\Filament\Resources\BookWritters\Pages;

use App\Filament\Resources\BookWritters\BookWritterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookWritters extends ListRecords
{
    protected static string $resource = BookWritterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
