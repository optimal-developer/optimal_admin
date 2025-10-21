<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('role_id')
                    ->label('Akses Pengguna')
                    ->options(\App\Models\Roles::all()->pluck('name', 'id'))
                    ->placeholder('Pilih Akses Pengguna')
                    ->required(),
                Select::make('program_category')->label('Divisi')->options([
                    'ISBN' => 'ISBN',
                    'ISSN' => 'ISSN',
                    'HKI' => 'HKI',
                ])->placeholder('Pilih Program')->required(),
                TextInput::make('name')->label('Nama Pengguna')
                    ->required(),
                TextInput::make('email')->label('Email Pengguna')
                    ->email()
                    ->required(),
                TextInput::make('password')->label('Kata Sandi')
                    ->password()
                    ->required(function (string $context): bool {
                        return $context === 'create';
                    }),
                TextInput::make('password_confirmation')->label('Konfirmasi Kata Sandi')
                    ->password()
                    ->required(function (string $context): bool {
                        return $context === 'create';
                    }),
            ]);
    }
}
