<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class TaskActivityChart extends ChartWidget
{
    protected ?string $heading = 'Task Activity Chart';

    protected int | string | array $columnSpan = [
        'md' => 12,
        'xl' => 8,
    ];

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Total Task',
                    'data' => [15, 28, 22, 38, 30, 45, 40],

                    // Styling Garis
                    'borderColor' => '#FBBF24', // Amber-400 (Kuning Emas)
                    'borderWidth' => 3,
                    'pointBackgroundColor' => '#FFFFFF',
                    'pointBorderColor' => '#FBBF24',
                    'pointBorderWidth' => 2,
                    'pointRadius' => 0, // Sembunyikan titik kecuali di-hover agar bersih seperti gambar
                    'pointHoverRadius' => 6,

                    // Styling Area Bawah (Gradasi/Fill)
                    'fill' => true,
                    // Menggunakan warna solid transparan (Chart.js PHP sulit buat gradien linear tanpa plugin JS custom, ini solusi terdekat)
                    'backgroundColor' => 'rgba(251, 191, 36, 0.1)',

                    // Membuat garis melengkung
                    'tension' => 0.4,
                ],
            ],
            // Label Sumbu X (Senin, Selasa, dll)
            'labels' => ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => false], // Hilangkan legenda kotak di atas
                'tooltip' => ['enabled' => true],
            ],
            'scales' => [
                'y' => [
                    'display' => true,
                    'ticks' => [
                        'stepSize' => 10,
                        'color' => '#9CA3AF', // Warna text sumbu Y abu-abu soft
                        'font' => ['family' => 'Plus Jakarta Sans', 'size' => 10],
                    ],
                    'grid' => [
                        'color' => '#F3F4F6', // Garis grid sangat tipis
                        'borderDash' => [5, 5], // Garis putus-putus
                        'drawBorder' => false, // Hilangkan garis sumbu utama
                    ],
                ],
                'x' => [
                    'grid' => ['display' => false], // Hilangkan grid vertikal
                    'ticks' => [
                        'color' => '#9CA3AF',
                        'font' => ['family' => 'Plus Jakarta Sans'],
                    ],
                    'border' => ['display' => false],
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
