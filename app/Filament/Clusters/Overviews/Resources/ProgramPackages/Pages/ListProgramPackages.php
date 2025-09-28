<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages;

use App\Filament\Clusters\Overviews\Resources\ProgramPackages\ProgramPackagesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ListProgramPackages extends ListRecords
{
    protected static string $resource = ProgramPackagesResource::class;

    protected static ?string $slug = 'paket-program';

    protected static ?string $title = 'Paket Program';

    protected static ?string $pageTitle = 'Paket Program';

    protected static string|UnitEnum|null $navigationGroup = 'Paket Program';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Paket')->icon(Heroicon::Plus)->color('primary'),
        ];
    }
}
