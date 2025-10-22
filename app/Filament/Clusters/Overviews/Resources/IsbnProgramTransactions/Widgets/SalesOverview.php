<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use App\Models\IsbnProgramTransaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class SalesOverview extends BaseWidget
{
        public ?string $filter = 'week';

        protected function getListeners(): array
        {
            return [
                'salesChartFilterUpdated' => 'updateFilter',
            ];
        }

        public function updateFilter(string $filter): void
        {
            $this->filter = $filter;
        }

        protected function getFilters(): ?array
    {
        return [
            'week' => 'Mingguan',
            'month' => 'Bulanan',
            'year' => 'Tahunan',
        ];
    }

    protected function getStats(): array
    {
        $excludedStatusIds = [2,5,6,7];

        $totalSales = IsbnProgramTransaction::query()
            ->whereIn('status_id', $excludedStatusIds);
        $trend = Trend::query($totalSales);
        switch ($this->filter) {
            case 'week':
                $trend->between(
                    start: now('Asia/Jakarta')->subWeek(),
                    end: now('Asia/Jakarta'),
                )->perDay();
                break;
            case 'month':
                $trend->between(
                    start: now('Asia/Jakarta')->subMonth(),
                    end: now('Asia/Jakarta'),
                )->perDay();
                break;
            case 'year':
                $trend->between(
                    start: now('Asia/Jakarta')->subYear(),
                    end: now('Asia/Jakarta'),
                )->perYear();
                break;
            default:
                $trend->between(
                    start: now('Asia/Jakarta')->subMonth(),
                    end: now('Asia/Jakarta'),
                )->perMonth();
                break;
        }
        $filteredTrend = $trend->sum('amount');
        // You can add more stats here, e.g., weekly sales, monthly sales, etc.
        // For simplicity, I'm just adding total sales for now.

        return [
            Stat::make('Total Pendapatan', 'Rp. ' . number_format($filteredTrend->map(fn (TrendValue $value) => $value->aggregate)->sum(), 0, ',', '.'))
                ->description('Total pendapatan ' . $this->getFilters()[$this->filter] . ' yang didapatkan.')
                ->color('success'),
        ];
    }
}
