<?php

namespace App\Filament\Resources\BookStatuses\Pages;

use App\Filament\Resources\BookStatuses\BookStatusResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBookStatus extends EditRecord
{
    protected static string $resource = BookStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
