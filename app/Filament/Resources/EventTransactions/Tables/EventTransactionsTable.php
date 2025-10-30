<?php

namespace App\Filament\Resources\EventTransactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event_type')
                    ->label('Jenis Acara')
                    ->searchable(),
                TextColumn::make('event_name')
                    ->label('Judul Acara')
                    ->searchable(),
                TextColumn::make('username')
                    ->label('Nama Peserta')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->label('Nomor Telepon')
                    ->searchable(),
                TextColumn::make('event_date')
                    ->label('Tanggal Acara')
                    ->date('d F Y')
                    ->searchable(),
                TextColumn::make('event_time')
                    ->label('Waktu Acara')
                    ->time('H:i')
                    ->searchable(),
                TextColumn::make('event_location')
                    ->label('Lokasi Acara')
                    ->searchable(),
                TextColumn::make('payment_method.name')
                    ->label('Metode Pembayaran')
                    ->formatStateUsing(function ($state) {
                        return $state ?? '-';
                    })
                    ->searchable(),
                TextColumn::make('receipt_proof')
                    ->label('Bukti Pembayaran')
                    ->formatStateUsing(function ($state) {
                        if ($state) {
                            return resource_path($state);
                        }
                        return '-';
                    })
                    ->searchable(),
                TextColumn::make('event_price')
                    ->label('Jumlah Pembayaran')
                    ->formatStateUsing(function ($state) {
                        if ($state > 0) {
                            return 'Rp ' . number_format($state, 0, ',', '.');
                        } else {
                            return 'Gratis';
                        }
                    })
                    ->searchable(),
                TextColumn::make('event_status.name')->label('Status Acara')
                    ->searchable()
                    ->sortable(),

            ])
            ->recordUrl(null)
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
