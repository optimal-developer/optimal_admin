<?php

namespace App\Filament\Resources\BookCategories\Pages;

use App\Filament\Resources\BookCategories\BookCategoriesResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateBookCategories extends CreateRecord
{
    protected static string $resource = BookCategoriesResource::class;
    protected static ?string $title = 'Tambah Kategori Buku';
    protected static ?string $slug = 'book-categories';
    protected static ?string $label = 'Kategori Buku';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kerja Bagus!';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Kategori Buku berhasil ditambahkan';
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
