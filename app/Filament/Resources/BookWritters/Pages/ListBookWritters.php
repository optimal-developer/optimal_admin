<?php

namespace App\Filament\Resources\BookWriters\Pages;

use App\Filament\Resources\BookWriters\BookWriterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListBookWriters extends ListRecords
{
    protected static string $resource = BookWriterResource::class;
    protected static ?string $title = 'Daftar Penulis';
    protected static ?string $slug = 'book-writers';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penulis')->icon(Heroicon::Plus)->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
