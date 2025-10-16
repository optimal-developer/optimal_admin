<?php

namespace App\Filament\Resources\IsbnTypes\Pages;

use App\Filament\Resources\IsbnTypes\IsbnTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIsbnType extends EditRecord
{
    protected static string $resource = IsbnTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
