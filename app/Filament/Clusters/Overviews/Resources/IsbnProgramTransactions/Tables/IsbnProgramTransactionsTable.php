<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class IsbnProgramTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('isbn_program_id.program_name')->label('Nama Program')
                    ->sortable(),
                TextColumn::make('member_id.full_name')->label('Nama Pelanggan')
                    ->sortable(),
                TextColumn::make('pack_id.pack_name')->label('Paket')
                    ->sortable(),
                TextColumn::make('payment_method_id.name')->label('Metode Pembayaran')
                    ->sortable(),
                TextColumn::make('amount')->label('Nominal Pembayaran')
                    ->formatStateUsing(fn (string $state): string => Carbon::parse($state)->format('Rp. %s', number_format($state, 0, ',', '.')))
                    ->sortable(),
                TextColumn::make('transactionable_type')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                TextColumn::make('status')->label('Status')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
