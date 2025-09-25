<?php

namespace App\Filament\Resources\Institutions\Pages;

use App\Filament\Resources\Institutions\InstitutionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditInstitution extends EditRecord
{
    protected static string $resource = InstitutionResource::class;
    protected static ?string $title = 'Edit Kampus/Instansi';
    protected static ?string $pageTitle = 'Edit Kampus/Instansi';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterUpdate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            // DeleteAction::make(),
        ];
    }

    protected function getUpdatedNotificationTitle(): ?string
    {
        return 'Kampus/Instansi berhasil diubah';
    }

    protected function getUpdatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::Check)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
