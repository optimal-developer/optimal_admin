<?php

namespace App\Filament\Resources\IsbnTypes\Pages;

use App\Filament\Resources\IsbnTypes\IsbnTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIsbnTypes extends ListRecords
{
    protected static string $resource = IsbnTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
