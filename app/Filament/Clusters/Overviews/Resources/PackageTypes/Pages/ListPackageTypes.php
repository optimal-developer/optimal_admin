<?php

namespace App\Filament\Clusters\Overviews\Resources\PackageTypes\Pages;

use App\Filament\Clusters\Overviews\Resources\PackageTypes\PackageTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListPackageTypes extends ListRecords
{
    protected static string $resource = PackageTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Kategori Paket')->icon(Heroicon::Plus)->color('primary'),
        ];
    }
}
