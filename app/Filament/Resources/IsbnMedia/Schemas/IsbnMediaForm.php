<?php

namespace App\Filament\Resources\IsbnMedia\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IsbnMediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Media Penerbitan')
                    ->required(),
                TextInput::make('description')->label('Deskripsi'),
            ]);
    }
}
