<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnBooks\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnBooks\IsbnBookResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;


class EditIsbnBook extends EditRecord
{
    protected static string $resource = IsbnBookResource::class;

    protected static ?string $title = 'Edit Buku ISBN';
    protected static ?string $pageTitle = 'Edit Buku ISBN';
    protected static ?string $slug = 'edit-isbn-book';

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function getUpdatedNotificationTitle(): ?string
    {
        return 'Buku ISBN berhasil diperbaharui';
    }

    public function getUpdatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    public function getUpdatedNotificationColor(): ?string
    {
        return 'success';
    }

    public function getUpdatedNotificationMessage(): ?string
    {
        return 'Buku ISBN berhasil diperbaharui';
    }

    public function getRedirectUrlAfterUpdate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::PencilSquare)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }
}
