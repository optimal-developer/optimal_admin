<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnTopics\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnTopics\IsbnTopicResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditIsbnTopic extends EditRecord
{
    protected static string $resource = IsbnTopicResource::class;
    protected static ?string $title = 'Edit Topik ISBN';
    protected static ?string $pageTitle = 'Edit Topik ISBN';

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function getUpdatedNotificationTitle(): ?string
    {
        return 'Topik ISBN berhasil diperbaharui';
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
        return 'Topik ISBN berhasil diperbaharui';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Perbaharui')->icon(Heroicon::PencilSquare)->color('primary'),
            $this->getCancelFormAction()->label('Batal')->color('danger')->icon(Heroicon::XCircle),
        ];
    }
}
