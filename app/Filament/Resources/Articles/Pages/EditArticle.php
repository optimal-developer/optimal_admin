<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;


class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;
    protected static ?string $title = 'Perbaharui Buku';

    protected function authorizeAccess(): void
    {
        abort_unless(static::getResource()::canEdit($this->getRecord()), 403);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getRedirectUrlAfterDelete(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Kerja Bagus!';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Artikel berhasil diperbaharui';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::PencilSquare)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }

}
