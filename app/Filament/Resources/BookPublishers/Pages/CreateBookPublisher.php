<?php

namespace App\Filament\Resources\BookPublishers\Pages;

use App\Filament\Resources\BookPublishers\BookPublisherResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBookPublisher extends CreateRecord
{
    protected static string $resource = BookPublisherResource::class;
}
