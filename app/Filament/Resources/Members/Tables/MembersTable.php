<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\Member;


class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Nama Lengkap beserta Gelar')
                    ->searchable(),
                TextColumn::make('phone_number')->label('Nomor Telepon')
                    ->searchable(),
                TextColumn::make('institution.name')->label('Kampus/Institusi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('major.major_name')->label('Jurusan')
                    ->sortable(),
                TextColumn::make('position')->label('Jabatan')
                    ->searchable(),
                TextColumn::make('is_active')->label('Status')->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Tidak Aktif')->badge()->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Persetujuan Anggota')
                    ->modalDescription('Apakah Anda yakin ingin menyetujui anggota ini?')
                    ->modalSubmitActionLabel('Ya, Setujui')
                    ->action(fn (Member $record) => $record->update(['is_active' => true]))
                    ->visible(fn (Member $record) => !$record->is_active),
                Action::make('disapprove')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Anggota')
                    ->modalDescription('Apakah Anda yakin ingin menolak anggota ini?')
                    ->modalSubmitActionLabel('Ya, Tolak')
                    ->action(fn (Member $record) => $record->update(['is_active' => false]))
                    ->visible(fn (Member $record) => $record->is_active),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Data'),
                ]),
            ]);
    }
}
