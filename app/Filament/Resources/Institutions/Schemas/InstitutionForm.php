<?php

namespace App\Filament\Resources\Institutions\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class InstitutionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                TextInput::make('name')->label('Nama Kampus/Instansi')
                    ->required(),
                Hidden::make('created_by')
                    ->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')
                    ->default(auth('web')->user()->id),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->inline(false)
                    ->default(true)
                    ->required(),
            ]);
    }
}
