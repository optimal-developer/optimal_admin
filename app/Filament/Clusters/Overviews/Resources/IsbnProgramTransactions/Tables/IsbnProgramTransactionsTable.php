<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use App\Filament\Pages\InvoicePage;
use App\Models\IsbnBook;
use App\Models\IsbnTopic;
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
use Filament\Tables\Table;
use Torgodly\Html2Media\Actions\Html2MediaAction;
use Filament\Tables\Filters\SelectFilter;
use App\Models\PaymentMethod;
use Filament\Tables\Columns\Summarizers\Sum;

class IsbnProgramTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([
                TextColumn::make('transaction_code')
                    ->label('No. Pesanan')
                    ->formatStateUsing(fn(string $state): string => $state)
                    ->sortable()
                    ->copyable()
                    ->extraAttributes(['style' => 'white-space: normal;min-width: 100px; font-weight: 600;'])
                    ->url(null),
                TextColumn::make('isbn_program.program_name')->label('Nama Program')->extraAttributes(['style' => 'white-space: normal; min-width: 200px;'])
                    ->sortable(),
                TextColumn::make('pack.description')->label('Paket')->extraAttributes(['style' => 'white-space: normal;min-width: 200px;'])
                    ->sortable(),
                TextColumn::make('full_name')->label('Nama Penulis')->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable(),
                TextColumn::make('transactionable')->label('Judul Buku')
                    ->extraAttributes(['style' => 'white-space: normal; min-width: 300px;'])
                    ->formatStateUsing(
                        function ($state, $record) {
                            if (!is_array($state)) {
                                return ''; // Handle cases where $state is not an array (e.g., null or malformed string)
                            }

                            if ($record->isbn_program_id == 1) {
                                $bookTitle = ucwords(strtolower($state['book_title']));

                                return $bookTitle;
                            } elseif ($record->isbn_program_id == 5) {
                                $bookTitle = ucwords(strtolower($state['title'] ?? ''));

                                return $bookTitle;
                            } else {
                                $title = IsbnBook::where('id', $state['book_title_id'])->first();
                                $bookTitle = ucwords(strtolower($title->title));

                                $topic = IsbnTopic::where('id', $state['book_topics_id'])->first();
                                $topicName = $topic->topic_name;

                                return $bookTitle . '<br/><span class="text-xs">' . $topicName . '</span>';
                            }
                        }
                    )
                    ->html()
                    ->sortable(),

                TextColumn::make('paymentMethod.name')->label('Metode Pembayaran')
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
                TextColumn::make('created_at')->label('Tanggal Pesanan')->sortable()->date('d M Y')->extraAttributes(['style' => 'white-space: normal;min-width: 100px;']),
                TextColumn::make('amount')->label('Nominal Pembayaran')
                    ->formatStateUsing(fn(string $state): string => 'Rp. ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->summarize(Sum::make()->label('Total Pembayaran')->formatStateUsing(fn(float $state): string => 'Rp. ' . number_format((float) $state, 0, ',', '.')))->extraAttributes(['style' => 'white-space: normal;min-width: 100px;']),
            ])
            ->filters([
                SelectFilter::make('status_id')->label('Status Transaksi')
                    ->multiple()
                    ->options(IsbnTransactionStatus::all()->pluck('status', 'id')),
                SelectFilter::make('payment_method_id')->label('Metode Pembayaran')
                    ->multiple()
                    ->options(PaymentMethod::all()->pluck('name', 'id')),
            ])
            ->filtersApplyAction(fn($livewire) => $livewire->resetPage())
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
                    ViewAction::make('detailOrder')
                        ->modalContent(fn($record) => view('filament.modals.detail', ['record' => $record]))
                        ->modalHeading(fn($record) => 'Detail Pesanan ' . $record->transaction_code)
                        ->label('Detail Pesanan')
                        ->visible(fn($record) => $record->status_id !== 6 && $record->status_id !== 7)
                        ->icon('heroicon-o-eye')
                        ->schema([])
                        ->modalCancelActionLabel('Tutup')
                        ->modalFooterActions([
                            Html2MediaAction::make('print')
                                ->pageBreakMode('section', ['css', 'legacy'])
                                ->print(true)
                                ->orientation('portrait')
                                ->format('a6')
                                ->margins(6, 5, 6, 5)
                                ->label('Print')
                                ->icon('heroicon-o-printer')
                                ->requiresConfirmation()
                                ->content(fn($record) => view('filament.modals.print', ['record' => $record->load('transactionable')])),

                        ]),
                    Action::make('invoice')->label('Invoice')->url(fn($record) => InvoicePage::getUrl(['record' => $record->id]))->visible(fn($record) => $record->status_id === 6 || $record->status_id === 7)->icon('heroicon-o-printer'),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                FilamentExportHeaderAction::make('export')->directDownload(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
