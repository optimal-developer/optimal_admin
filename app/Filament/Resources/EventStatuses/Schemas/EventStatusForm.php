<?php

namespace App\Filament\Resources\EventStatuses\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class EventStatusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama Status')
                    ->required(),
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                Toggle::make('is_active')->label('Aktif')
                    ->inline(false)
                    ->required(),
                Hidden::make('created_by')
                    ->required()
                    ->default(auth('web')->user()->id),
                Hidden::make('updated_by')
                    ->default(auth('web')->user()->id),
            ]);
    }
}
