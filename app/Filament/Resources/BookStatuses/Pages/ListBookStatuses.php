<?php

namespace App\Filament\Resources\BookStatuses\Pages;

use App\Filament\Resources\BookStatuses\BookStatusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookStatuses extends ListRecords
{
    protected static string $resource = BookStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
