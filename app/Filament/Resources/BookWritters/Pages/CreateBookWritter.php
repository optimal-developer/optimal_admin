<?php

namespace App\Filament\Resources\BookWritters\Pages;

use App\Filament\Resources\BookWritters\BookWritterResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;


class CreateBookWritter extends CreateRecord
{
    protected static string $resource = BookWritterResource::class;
    protected static ?string $title = 'Tambah Penulis';
    protected static ?string $slug = 'book-writters';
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
