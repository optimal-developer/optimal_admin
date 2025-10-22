<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Tables;

use App\Filament\Pages\InvoicePage;
use App\Models\IsbnTransactionStatus;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use Filament\Tables\Table;
use Filament\Actions\Exports\Enums\ExportFormat;

class IsbnProgramTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transaction_code')
                ->label('No. Pesanan')
                ->formatStateUsing(fn (string $state): string => $state)
                ->sortable()
                ->copyable()
                ->extraAttributes(['style' => 'white-space: normal;min-width: 100px; font-weight: 600;'])
                ->url(null),
                TextColumn::make('isbn_program.program_name')->label('Nama Program')->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable(),
                TextColumn::make('full_name')->label('Nama Pelanggan')->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable(),
                TextColumn::make('pack.description')->label('Paket')->extraAttributes(['style' => 'white-space: normal;min-width: 200px;'])
                    ->sortable(),
                TextColumn::make('paymentMethod.name')->label('Metode Pembayaran')
                    ->sortable(),
                TextColumn::make('amount')->label('Nominal Pembayaran')
                    ->formatStateUsing(fn(string $state): string => 'Rp. ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('status.status')->label('Status')
                    ->searchable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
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
                ActionGroup::make([
                    Action::make('updateStatus')
                        ->label('Ubah Status')
                        ->icon('heroicon-o-pencil-square')
                        ->fillForm(fn($record) => [
                            'status_id' => $record->status_id,
                        ])
                        ->schema([
                            Select::make('status_id')
                                ->label('Status Transaksi')
                                ->options(IsbnTransactionStatus::pluck('status', 'id'))
                                ->required(),
                        ])
                        ->action(function ($record, array $data, $livewire) {
                            $record->update([
                                'status_id' => $data['status_id'],
                            ]);

                            Notification::make()
                                ->title('Status berhasil diperbarui')
                                ->success()
                                ->send();

                            $livewire->dispatch('tableUpdated');
                        }),
                    ViewAction::make()->label('Lihat')->url(fn($record) => InvoicePage::getUrl(['record' => $record->id])),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                FilamentExportHeaderAction::make('export')->directDownload(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
