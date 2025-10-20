<?php

namespace App\Filament\Resources\GroupReadings\Pages;

use App\Filament\Resources\GroupReadings\GroupReadingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGroupReadings extends ListRecords
{
    protected static string $resource = GroupReadingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Kelompok Pembaca')->icon('heroicon-s-plus')->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
