<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\IsbnProgramTransaction;

class ProgramOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Semua Pembayaran', IsbnProgramTransaction::count())
                ->description('Total semua pembayaran')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Menunggu Pembayaran', IsbnProgramTransaction::where('status_id', '1')->count())
                ->description('Pembayaran yang belum selesai')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('gray')
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Sudah di Bayar', IsbnProgramTransaction::where('status_id', '2')->count())
                ->description('Pembayaran yang sudah berhasil')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('gray')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Dibatalkan', IsbnProgramTransaction::where('status_id', '3')->count())
                ->description('Pembayaran yang dibatalkan')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('gray')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Ditolak', IsbnProgramTransaction::where('status_id', '4')->count())
                ->description('Pembayaran yang ditolak')
                ->descriptionIcon('heroicon-m-no-symbol')
                ->color('gray')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Diproses', IsbnProgramTransaction::where('status_id', '5')->count())
                ->description('Pembayaran sedang diproses')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('gray')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Dikirim', IsbnProgramTransaction::where('status_id', '6')->count())
                ->description('Produk sudah dikirim')
                ->descriptionIcon('heroicon-m-truck')
                ->color('gray')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
            Stat::make('Selesai', IsbnProgramTransaction::where('status_id', '7')->count())
                ->description('Transaksi selesai')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('gray')
                ->chart(null)
                ->extraAttributes(['class' => 'custom-stats-card']),
        ];
    }
}

