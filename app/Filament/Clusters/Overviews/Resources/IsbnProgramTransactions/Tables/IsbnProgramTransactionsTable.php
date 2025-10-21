<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Pages\InvoicePage;

class IsbnProgramTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('isbn_program.program_name')->label('Nama Program')->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable(),
                TextColumn::make('full_name')->label('Nama Pelanggan')->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable(),
                TextColumn::make('pack_name')->label('Paket')->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable(),
                TextColumn::make('paymentMethod.name')->label('Metode Pembayaran')
                    ->sortable(),
                TextColumn::make('amount')->label('Nominal Pembayaran')
                    ->formatStateUsing(fn (string $state): string => 'Rp. ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('transactionable_type')
                    ->label('Tipe Transaksi')
                    ->formatStateUsing(function (string $state, $record): string {
                        if ($record->transactionable) {
                            if (method_exists($record->transactionable, 'getDisplayName')) {
                                return $record->transactionable->getDisplayName();
                            }
                            // Fallback to existing logic if getDisplayName() is not found
                            if (isset($record->transactionable->title)) {
                                return $record->transactionable->title;
                            } elseif (isset($record->transactionable->name)) {
                                return $record->transactionable->name;
                            } elseif (isset($record->transactionable->program_name)) {
                                return $record->transactionable->program_name;
                            }
                        }
                        return class_basename($state);
                    })
                    ->searchable(),
                TextColumn::make('transactionable_id')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status.name')->label('Status')
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu Pembayaran' => 'warning',
                        'Sudah di Bayar' => 'success',
                        'Dibatalkan' => 'danger',
                        'Ditolak' => 'danger',
                        'Diproses' => 'info',
                        'Dikirim' => 'success',
                        'Selesai' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make()->label('Lihat')->url(fn($record) => InvoicePage::getUrl(['record' => $record->id])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
