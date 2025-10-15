<?php

namespace App\Filament\Resources\BookWritters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BookWritterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('institution')
                    ->required()
                    ->numeric(),
                TextInput::make('major')
                    ->required()
                    ->numeric(),
                TextInput::make('profession')
                    ->required(),
                TextInput::make('created_by')
                    ->required()
                    ->numeric(),
                TextInput::make('updated_by')
                    ->numeric(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
