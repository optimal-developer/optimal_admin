<?php

namespace App\Filament\Resources\BookPublishers\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class BookPublisherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')
                    ->default(Uuid::uuid4()->toString())
                    ->required(),
                TextInput::make('name')->label('Nama Penerbit/Distributor')
                    ->columnSpanFull()
                    ->required(),
                Toggle::make('is_active')->label('Aktif')
                    ->required(),
            ]);
    }
}
