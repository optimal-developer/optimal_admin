<?php

namespace App\Filament\Resources\BookPublishers\Pages;

use App\Filament\Resources\BookPublishers\BookPublisherResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateBookPublisher extends CreateRecord
{
    protected static string $resource = BookPublisherResource::class;
    protected static ?string $title = 'Tambah Penerbit/Distributor';
    protected static ?string $slug = 'book-publishers';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Penerbit/Distributor berhasil ditambahkan';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kerja Bagus!';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
