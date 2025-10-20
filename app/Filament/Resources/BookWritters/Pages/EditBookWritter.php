<?php

namespace App\Filament\Resources\BookWritters\Pages;

use App\Filament\Resources\BookWritters\BookWritterResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;


class EditBookWritter extends EditRecord
{
    protected static string $resource = BookWritterResource::class;
    protected static ?string $title = 'Perbaharui Penulis';
    protected static ?string $slug = 'book-writters';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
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
