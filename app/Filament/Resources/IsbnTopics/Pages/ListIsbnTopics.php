<?php

namespace App\Filament\Resources\IsbnTopics\Pages;

use App\Filament\Resources\IsbnTopics\IsbnTopicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListIsbnTopics extends ListRecords
{
    protected static string $resource = IsbnTopicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Topik ISBN')->color('primary')->icon(Heroicon::Plus),
        ];
    }
}
