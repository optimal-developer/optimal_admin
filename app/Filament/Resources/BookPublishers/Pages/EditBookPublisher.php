<?php

namespace App\Filament\Resources\BookPublishers\Pages;

use App\Filament\Resources\BookPublishers\BookPublisherResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditBookPublisher extends EditRecord
{
    protected static string $resource = BookPublisherResource::class;
    protected static ?string $title = 'Perbaharui Penerbit/Distributor';
    protected static ?string $slug = 'book-publishers';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getRedirectUrlAfterDelete(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kerja Bagus!';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Penerbit/Distributor berhasil diperbaharui';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::PencilSquare)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
