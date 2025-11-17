<?php

namespace App\Filament\Resources\RoleWriters\Pages;

use App\Filament\Resources\RoleWriters\RoleWriterResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateRoleWriter extends CreateRecord
{
    protected static string $resource = RoleWriterResource::class;
    protected static ?string $title = 'Tambah Peran Penulis';
    protected static ?string $slug = 'role-writers';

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
            ->title('Berhasil')
            ->body('Data berhasil ditambahkan');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
