<?php

namespace App\Filament\Resources\BookPublishers\Pages;

use App\Filament\Resources\BookPublishers\BookPublisherResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBookPublisher extends EditRecord
{
    protected static string $resource = BookPublisherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
