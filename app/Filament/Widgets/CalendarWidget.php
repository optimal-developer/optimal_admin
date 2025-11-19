<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Carbon\Carbon;

class CalendarWidget extends Widget
{
    protected string $view = 'filament.widgets.calendar-widget';

    protected int | string | array $columnSpan = [
        'md' => 12,
        'xl' => 4,
    ];

    // State Navigasi
    public int $currentYear;
    public int $currentMonth;

    // State Tanggal Terpilih (Format: Y-m-d)
    public string $selectedDate;

    public function mount()
    {
        $now = Carbon::now();
        $this->currentYear = $now->year;
        $this->currentMonth = $now->month;
        $this->selectedDate = $now->format('Y-m-d');
    }

    public function prevMonth()
    {
        // Selalu set ke tanggal 1 agar aman perpindahan bulannya
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->subMonth();

        $this->currentYear = $date->year;
        $this->currentMonth = $date->month;
    }

    public function nextMonth()
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->addMonth();

        $this->currentYear = $date->year;
        $this->currentMonth = $date->month;
    }

    public function selectDate($day)
    {
        // Bentuk tanggal lengkap
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, $day)->format('Y-m-d');

        $this->selectedDate = $date;

        // Kirim event ke MeetingListWidget
        $this->dispatch('date-selected', date: $date);
    }

    // Helper untuk View
    public function getViewData(): array
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);

        return [
            'monthName' => $date->format('F Y'),
            'daysInMonth' => $date->daysInMonth,
            'startDayOfWeek' => $date->dayOfWeek, // 0 (Minggu) - 6 (Sabtu)
        ];
    }
}
