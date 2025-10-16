<?php

namespace App\Filament\Resources\GroupReadings\Pages;

use App\Filament\Resources\GroupReadings\GroupReadingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGroupReading extends EditRecord
{
    protected static string $resource = GroupReadingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
