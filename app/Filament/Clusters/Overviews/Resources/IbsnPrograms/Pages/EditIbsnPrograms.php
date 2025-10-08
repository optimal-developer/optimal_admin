<?php

namespace App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Pages;

use App\Filament\Clusters\Overviews\Resources\IbsnPrograms\IbsnProgramsResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditIbsnPrograms extends EditRecord
{
    protected static string $resource = IbsnProgramsResource::class;
    protected static ?string $title = 'Edit Program';
    protected static ?string $pageTitle = 'Edit Program';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterUpdate(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::Check)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }

}
