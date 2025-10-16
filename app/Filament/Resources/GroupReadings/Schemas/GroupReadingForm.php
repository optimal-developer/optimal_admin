<?php

namespace App\Filament\Resources\GroupReadings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GroupReadingForm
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
