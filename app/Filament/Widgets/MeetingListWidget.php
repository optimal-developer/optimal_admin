<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Livewire\Attributes\On; // <--- WAJIB ADA
use Carbon\Carbon;

class MeetingListWidget extends Widget
{
    protected string $view = 'filament.widgets.meeting-list-widget';

    protected int | string | array $columnSpan = [
        'md' => 12,
        'xl' => 4,
    ];

    public string $displayDate; // Untuk Judul (ex: "Nov 19")
    public array $meetings = []; // Data Meeting

    public function mount()
    {
        // Load hari ini saat pertama buka
        $this->loadMeetings(Carbon::now()->format('Y-m-d'));
    }

    // Listener Event
    #[On('date-selected')]
    public function onDateSelected($date)
    {
        $this->loadMeetings($date);
    }

    public function loadMeetings($dateString)
    {
        $date = Carbon::parse($dateString);
        $this->displayDate = $date->format('M j, Y');

        // Logika Dummy Data Sederhana
        $isToday = $date->isToday();
        $isTomorrow = $date->isTomorrow();

        if ($isToday) {
            $this->meetings = [
                [
                    'title' => 'Project Kickoff Meeting',
                    'time' => '10:00 AM - 11:00 AM',
                    'avatar' => 'PK',
                    'color' => 'bg-gray-200 text-gray-600'
                ],
                [
                    'title' => 'Design Team Huddle',
                    'time' => '02:00 PM - 03:00 PM',
                    'avatar' => 'DT',
                    'color' => 'bg-blue-100 text-blue-600'
                ]
            ];
        } elseif ($isTomorrow) {
            $this->meetings = [
                [
                    'title' => 'Client Feedback Session',
                    'time' => '09:00 AM - 10:30 AM',
                    'avatar' => 'CF',
                    'color' => 'bg-orange-100 text-orange-600'
                ]
            ];
        } else {
            $this->meetings = [];
        }
    }
}
