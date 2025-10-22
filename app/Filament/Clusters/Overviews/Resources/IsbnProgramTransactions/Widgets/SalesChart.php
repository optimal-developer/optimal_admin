<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use App\Models\IsbnProgramTransaction;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class SalesChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Penjualan';

    protected int|string|array $columnSpan = 'full';

    public ?string $filter = 'week';

    public function updatedFilter(): void
    {
        $this->dispatch('salesChartFilterUpdated', filter: $this->filter);
    }

    protected function getFilters(): ?array
    {
        return [
            'week' => 'Mingguan',
            'month' => 'Bulanan',
            'year' => 'Tahunan',
        ];
    }

    protected function getData(): array
    {
        $excludedStatusIds = [2,5,6,7];

        $baseQuery = IsbnProgramTransaction::query()
            ->whereIn('status_id', $excludedStatusIds);

        $trend = Trend::query($baseQuery);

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

        return [
            'type' => $this->getType(),
            'datasets' => [
                [
                    'label' => 'Penjualan',
                    'data' => $filteredTrend->map(fn (TrendValue $value) => $value->aggregate),
                    'fill' => false,

                ],
            ],
            'labels' => $filteredTrend->map(fn (TrendValue $value) => $value->date),

        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
