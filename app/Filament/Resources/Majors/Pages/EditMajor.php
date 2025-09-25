<?php

namespace App\Filament\Resources\Majors\Pages;

use App\Filament\Resources\Majors\MajorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditMajor extends EditRecord
{
    protected static string $resource = MajorResource::class;
    protected static ?string $title = 'Edit Jurusan';
    protected static ?string $pageTitle = 'Edit Jurusan';
    protected static ?string $slug = 'slug';

    protected function getHeaderActions(): array
    {
        return [
            // DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterUpdate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getUpdatedNotificationTitle(): ?string
    {
        return 'Kampus/Instansi berhasil diubah';
    }

    protected function getUpdatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::Check)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
