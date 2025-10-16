<?php

namespace App\Filament\Resources\LibraryTypes\Pages;

use App\Filament\Resources\LibraryTypes\LibraryTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLibraryType extends EditRecord
{
    protected static string $resource = LibraryTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
