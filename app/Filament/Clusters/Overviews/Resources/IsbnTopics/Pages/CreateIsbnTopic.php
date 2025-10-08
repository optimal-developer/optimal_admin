<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnTopics\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnTopics\IsbnTopicResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateIsbnTopic extends CreateRecord
{
    protected static string $resource = IsbnTopicResource::class;
    protected static ?string $title = 'Tambah Topik ISBN';
    protected static ?string $pageTitle = 'Tambah Topik ISBN';
    protected static ?string $slug = 'create-isbn-topic';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Topik ISBN berhasil ditambahkan';
    }

    protected function getCreatedNotificationMessage(): ?string
    {
        return 'Topik ISBN berhasil ditambahkan';
    }

    protected function getCreatedNotificationIcon(): ?string
    {
        return 'heroicon-s-check-circle';
    }

    protected function getCreatedNotificationColor(): ?string
    {
        return 'success';
    }

    protected function getRedirectUrlAfterCreate(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Simpan')->icon(Heroicon::PlusCircle)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }
}
