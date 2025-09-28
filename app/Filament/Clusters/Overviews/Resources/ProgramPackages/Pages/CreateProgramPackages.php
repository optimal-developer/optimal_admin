<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Pages;

use App\Filament\Clusters\Overviews\Resources\ProgramPackages\ProgramPackagesResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class CreateProgramPackages extends CreateRecord
{
    protected static string $resource = ProgramPackagesResource::class;

    protected static ?string $slug = 'add-package';

    protected static ?string $title = 'Tambah Paket';

    protected static ?string $pageTitle = 'Tambah Paket';

    protected static string|UnitEnum|null $navigationGroup = 'Paket Program';

    protected function getRedirectUrl(): string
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
        return 'Paket Program berhasil ditambahkan';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Paket Program berhasil ditambahkan';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah Paket')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }
}
