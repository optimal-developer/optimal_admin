<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods\Tables;

use App\Models\PaymentMethod;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\URL;
use Filament\Support\Icons\Heroicon;

class PaymentMethodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Bank')
                    ->searchable(),
                TextColumn::make('code')->label('Nomor Rekening')
                    ->searchable(),

                TextColumn::make('description')->label('Deskripsi')
                    ->searchable(),
                TextColumn::make('icon')->label('Icon')
                    ->getStateUsing(function (PaymentMethod $record): string {
                        return $record->icon ? "<img src='".URL::to('/storage', $record->icon)."' width='50px'/>" : '<img src="'.URL::to('/placeholder.png').'" width="50px"/>';
                    })->html(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                ->label('Hapus')
                ->color('danger')
                ->icon(Heroicon::Trash)
                ->requiresConfirmation()
                ->modalHeading('Hapus Metode Pembayaran')
                ->modalDescription('Apakah Anda yakin ingin menghapus metode pembayaran ini?')
                ->successNotificationTitle('Metode Pembayaran berhasil dihapus')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
