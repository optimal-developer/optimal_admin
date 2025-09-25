<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('slug')->hidden(),
                TextEntry::make('full_name')->label('Nama Lengkap beserta Gelar'),
                TextEntry::make('phone_number')->label('Nomor Telepon')->formatStateUsing(function ($state) {
                    return '+62' . substr($state, 1);
                }),
                TextEntry::make('institution.name')->label('Kampus/Institusi'),
                TextEntry::make('major.major_name')->label('Jurusan'),
                TextEntry::make('position')->label('Jabatan'),
                TextEntry::make('is_active')->label('Status')->formatStateUsing(function ($state) {
                    return $state ? 'Aktif' : 'Tidak Aktif';
                })->badge()->color($schema->getRecord()->is_active ? 'success' : 'danger'),
            ]);
    }
}
