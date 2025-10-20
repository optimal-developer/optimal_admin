<?php

namespace App\Filament\Resources\GroupReadings\Pages;

use App\Filament\Resources\GroupReadings\GroupReadingResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateGroupReading extends CreateRecord
{
    protected static string $resource = GroupReadingResource::class;
    protected static ?string $title = 'Tambah Kelompok Pembaca';
    protected static ?string $slug = 'group-readings';
    protected static ?string $label = 'Kelompok Pembaca';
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
            ->body('Data berhasil ditambahkan');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Tambah')->icon(Heroicon::Plus)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger')
        ];
    }

}
