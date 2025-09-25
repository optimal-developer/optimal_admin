<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Name Pengguna'),
                TextEntry::make('email')
                    ->label('Email Pengguna'),
                TextEntry::make('email_verified_at')
                    ->label('Email Terverifikasi')
                    ->formatStateUsing(function ($state) {
                        return !empty($state) ? 'Terverifikasi' : 'Belum Terverifikasi';
                    })
                    ->badge()
                    ->color(!empty($schema->getRecord()->email_verified_at) ? 'success' : 'danger'),
            ]);
    }
}
