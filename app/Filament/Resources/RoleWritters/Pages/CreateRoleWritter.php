<?php

namespace App\Filament\Resources\RoleWritters\Pages;

use App\Filament\Resources\RoleWritters\RoleWritterResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateRoleWritter extends CreateRecord
{
    protected static string $resource = RoleWritterResource::class;
    protected static ?string $title = 'Tambah Peran Penulis';
    protected static ?string $slug = 'role-writters';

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
