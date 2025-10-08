<?php

namespace App\Filament\Clusters\Overviews\Resources\PackageTypes\Pages;

use App\Filament\Clusters\Overviews\Resources\PackageTypes\PackageTypeResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreatePackageType extends CreateRecord
{
    protected static string $resource = PackageTypeResource::class;

    protected static ?string $title = 'Tambah Kategori Paket';

    protected static ?string $pageTitle = 'Tambah Kategori Paket';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah Kategori Paket')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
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
        return 'Kategori Paket berhasil ditambahkan';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kategori Paket berhasil ditambahkan';
    }
}
