<?php

namespace App\Filament\Resources\BookCategories\Pages;

use App\Filament\Resources\BookCategories\BookCategoriesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;


class ListBookCategories extends ListRecords
{
    protected static string $resource = BookCategoriesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Kategori Buku')->icon(Heroicon::Plus)->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
