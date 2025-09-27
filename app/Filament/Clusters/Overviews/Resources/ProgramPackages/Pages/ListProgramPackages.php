<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages;

use App\Filament\Clusters\Overviews\Resources\ProgramPackages\ProgramPackagesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProgramPackages extends ListRecords
{
    protected static string $resource = ProgramPackagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
