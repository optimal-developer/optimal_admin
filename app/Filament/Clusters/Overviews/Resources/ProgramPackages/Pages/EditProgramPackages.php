<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages;

use App\Filament\Clusters\Overviews\Resources\ProgramPackages\ProgramPackagesResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditProgramPackages extends EditRecord
{
    protected static string $resource = ProgramPackagesResource::class;

    protected static ?string $title = 'Edit Paket';

    protected static ?string $pageTitle = 'Edit Paket';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterUpdate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationIcon(): string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Paket Program berhasil diperbaharui';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Paket Program berhasil diperbaharui';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::Check)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
