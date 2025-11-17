<?php

namespace App\Filament\Resources\RoleWriters\Pages;

use App\Filament\Resources\RoleWriters\RoleWriterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListRoleWriters extends ListRecords
{
    protected static string $resource = RoleWriterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Peran Penulis')->icon('heroicon-s-plus')->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
