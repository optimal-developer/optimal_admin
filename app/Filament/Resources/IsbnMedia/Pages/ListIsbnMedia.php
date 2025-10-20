<?php

namespace App\Filament\Resources\IsbnMedia\Pages;

use App\Filament\Resources\IsbnMedia\IsbnMediaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIsbnMedia extends ListRecords
{
    protected static string $resource = IsbnMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Media Penerbitan')->icon('heroicon-s-plus')->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
