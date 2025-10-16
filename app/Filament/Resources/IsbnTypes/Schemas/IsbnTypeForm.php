<?php

namespace App\Filament\Resources\IsbnTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IsbnTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('description')
                    ->required(),
            ]);
    }
}
