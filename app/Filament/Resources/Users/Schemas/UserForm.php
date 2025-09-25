<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama Pengguna')
                    ->required(),
                TextInput::make('email')->label('Email Pengguna')
                    ->email()
                    ->required(),
                TextInput::make('password')->label('Kata Sandi')
                    ->password()
                    ->required(),
                TextInput::make('password_confirmation')->label('Konfirmasi Kata Sandi')
                    ->password()
                    ->required(),
            ]);
    }
}
