<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnBooks\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnBooks\IsbnBookResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;


class CreateIsbnBook extends CreateRecord
{
    protected static string $resource = IsbnBookResource::class;
    protected static ?string $title = 'Tambah Buku ISBN';
    protected static ?string $pageTitle = 'Tambah Buku ISBN';
    protected static ?string $slug = 'create-isbn-book';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Buku ISBN berhasil ditambahkan';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getCreatedNotificationColor(): ?string
    {
        return 'success';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Buku ISBN berhasil ditambahkan';
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambahkan')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }
}
