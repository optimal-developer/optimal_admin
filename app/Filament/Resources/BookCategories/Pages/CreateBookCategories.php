<?php

namespace App\Filament\Resources\BookCategories\Pages;

use App\Filament\Resources\BookCategories\BookCategoriesResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBookCategories extends CreateRecord
{
    protected static string $resource = BookCategoriesResource::class;
}
