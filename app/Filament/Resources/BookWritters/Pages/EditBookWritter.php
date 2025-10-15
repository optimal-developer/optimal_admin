<?php

namespace App\Filament\Resources\BookWritters\Pages;

use App\Filament\Resources\BookWritters\BookWritterResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBookWritter extends EditRecord
{
    protected static string $resource = BookWritterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
