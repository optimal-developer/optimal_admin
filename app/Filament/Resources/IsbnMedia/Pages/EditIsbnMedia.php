<?php

namespace App\Filament\Resources\IsbnMedia\Pages;

use App\Filament\Resources\IsbnMedia\IsbnMediaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIsbnMedia extends EditRecord
{
    protected static string $resource = IsbnMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
