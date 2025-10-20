<?php

namespace App\Filament\Resources\RoleWritters\Pages;

use App\Filament\Resources\RoleWritters\RoleWritterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListRoleWritters extends ListRecords
{
    protected static string $resource = RoleWritterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Peran Penulis')->icon('heroicon-s-plus')->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
