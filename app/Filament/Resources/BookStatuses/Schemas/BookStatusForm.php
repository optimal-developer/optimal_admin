<?php

namespace App\Filament\Resources\BookStatuses\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class BookStatusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                TextInput::make('status')->label('Status Buku')
                    ->required(),
                TextInput::make('description')->label('Deskripsi')
                    ->required(),
                Hidden::make('created_by')
                    ->default(auth('web')->user()->id)
                    ->required(),
                Toggle::make('is_active')->label('Aktif')
                    ->required(),
            ]);
    }
}
