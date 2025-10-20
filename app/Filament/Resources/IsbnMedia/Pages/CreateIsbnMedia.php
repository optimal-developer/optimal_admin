<?php

namespace App\Filament\Resources\IsbnMedia\Pages;

use App\Filament\Resources\IsbnMedia\IsbnMediaResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateIsbnMedia extends CreateRecord
{
    protected static string $resource = IsbnMediaResource::class;
    protected static ?string $title = 'Tambah Media Penerbitan';
    protected static ?string $slug = 'create-isbn-media';
    protected static ?string $label = 'Media Penerbitan';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Kerja Bagus!')
            ->body('Media Penerbitan berhasil ditambahkan');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
