<?php

namespace App\Filament\Resources\RoleWritters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RoleWritterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('role')->label('Jenis Peran')
                    ->required(),
                TextInput::make('description')->label('Deskripsi'),
            ]);
    }
}
