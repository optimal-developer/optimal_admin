<?php

namespace App\Filament\Resources\RoleWriters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RoleWriterForm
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
