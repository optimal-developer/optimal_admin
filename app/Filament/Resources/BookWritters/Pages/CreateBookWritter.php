<?php

namespace App\Filament\Resources\BookWriters\Pages;

use App\Filament\Resources\BookWriters\BookWriterResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;


class CreateBookWriter extends CreateRecord
{
    protected static string $resource = BookWriterResource::class;
    protected static ?string $title = 'Tambah Penulis';
    protected static ?string $slug = 'book-writers';
    protected static ?string $label = 'Penulis';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Penulis berhasil ditambahkan';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Penulis berhasil ditambahkan';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getCreatedNotificationColor(): ?string
    {
        return 'success';
    }

    protected function getRedirectUrlAfterCreate(): ?string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
