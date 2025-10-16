<?php

namespace App\Filament\Resources\RoleWritters\Pages;

use App\Filament\Resources\RoleWritters\RoleWritterResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRoleWritter extends EditRecord
{
    protected static string $resource = RoleWritterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
