<?php

namespace App\Filament\Resources\RoleWritters\Pages;

use App\Filament\Resources\RoleWritters\RoleWritterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoleWritters extends ListRecords
{
    protected static string $resource = RoleWritterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
