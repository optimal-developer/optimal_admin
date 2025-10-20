<?php

namespace App\Filament\Resources\BookCategories\Pages;

use App\Filament\Resources\BookCategories\BookCategoriesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditBookCategories extends EditRecord
{
    protected static string $resource = BookCategoriesResource::class;
    protected static ?string $title = 'Perbaharui Kategori Buku';
    protected static ?string $slug = 'book-categories';
    protected static ?string $label = 'Kategori Buku';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Simpan')->icon(Heroicon::Pencil)->color('primary'),
            $this->getCancelFormAction()->label('Batalkan')->icon(Heroicon::XCircle)->color('danger'),
        ];
    }
}
