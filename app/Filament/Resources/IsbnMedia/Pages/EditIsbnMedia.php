<?php

namespace App\Filament\Resources\IsbnMedia\Pages;

use App\Filament\Resources\IsbnMedia\IsbnMediaResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditIsbnMedia extends EditRecord
{
    protected static string $resource = IsbnMediaResource::class;
    protected static ?string $title = 'Perbaharui Media Penerbitan';
    protected static ?string $label = 'Media Penerbitan';
    protected static ?string $slug = 'create-isbn-media';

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
            $this->getSaveFormAction()->label('Simpan')->icon('heroicon-s-check-circle')->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon('heroicon-s-x-circle')->color('danger'),
        ];
    }
}
