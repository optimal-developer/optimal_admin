<?php

namespace App\Filament\Resources\RoleWritters\Pages;

use App\Filament\Resources\RoleWritters\RoleWritterResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Notifications\Notification;

class EditRoleWritter extends EditRecord
{
    protected static string $resource = RoleWritterResource::class;
    protected static ?string $title = 'Perbaharui Peran Penulis';
    protected static ?string $slug = 'role-writters';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Kerja Bagus!')
            ->body('Data berhasil diubah');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Simpan')->icon(Heroicon::Pencil)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }


}
