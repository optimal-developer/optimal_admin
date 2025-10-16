<?php

namespace App\Filament\Resources\BookPublishers\Pages;

use App\Filament\Resources\BookPublishers\BookPublisherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookPublishers extends ListRecords
{
    protected static string $resource = BookPublisherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
