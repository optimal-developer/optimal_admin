<?php

namespace App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Pages;

use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\IbsnProgramsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ListIbsnPrograms extends ListRecords
{
    protected static string $resource = IbsnProgramsResource::class;
    protected static ?string $title = 'Program Penerbitan';
    protected static ?string $pageTitle = 'Program Penerbitan';
    protected static string|UnitEnum|null $navigationGroup = 'ISBN Managemen';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Program')->icon(Heroicon::Plus)->color('primary'),
        ];
    }
}
