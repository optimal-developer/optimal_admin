<?php

namespace App\Filament\Clusters\Overviews\Resources\PackageTypes\Pages;

use App\Filament\Clusters\Overviews\Resources\PackageTypes\PackageTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPackageType extends EditRecord
{
    protected static string $resource = PackageTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
