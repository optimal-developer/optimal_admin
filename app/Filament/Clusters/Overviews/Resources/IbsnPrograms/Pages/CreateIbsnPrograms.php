<?php

namespace App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Pages;

use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\IbsnProgramsResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateIbsnPrograms extends CreateRecord
{
    protected static string $resource = IbsnProgramsResource::class;
    protected static ?string $title = 'Tambah Program';
    protected static ?string $pageTitle = 'Tambah Program';
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
