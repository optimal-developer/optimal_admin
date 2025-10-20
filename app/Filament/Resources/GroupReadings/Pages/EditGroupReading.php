<?php

namespace App\Filament\Resources\GroupReadings\Pages;

use App\Filament\Resources\GroupReadings\GroupReadingResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGroupReading extends EditRecord
{
    protected static string $resource = GroupReadingResource::class;
    protected static ?string $title = 'Perbaharui Kelompok Pembaca';
    protected static ?string $slug = 'group-readings';
    protected static ?string $label = 'Kelompok Pembaca';

    protected function getRedirectUrl(): ?string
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
            $this->getSaveFormAction()->label('Simpan')->icon('heroicon-s-check-circle')->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon('heroicon-s-x-circle')->color('danger'),
        ];
    }
}
