<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages;

use App\Filament\Clusters\Overviews\Resources\ProgramPackages\ProgramPackagesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProgramPackages extends EditRecord
{
    protected static string $resource = ProgramPackagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
