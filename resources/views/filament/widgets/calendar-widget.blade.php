<x-filament::section class="!rounded-[2rem] border-none shadow-sm bg-white h-fit">
    @php
        $data = $this->getViewData();
    @endphp

    <div class="flex justify-between items-center mb-6 px-2">
        <h3 class="text-base font-bold text-gray-900">{{ $data['monthName'] }}</h3>
        <div class="flex gap-2">
            <button type="button" wire:click="prevMonth"
                class="p-1 hover:bg-gray-100 rounded-full text-gray-400 hover:text-gray-600">
                <x-heroicon-o-chevron-left class="w-4 h-4" />
            </button>
            <button type="button" wire:click="nextMonth"
                class="p-1 hover:bg-gray-100 rounded-full text-gray-400 hover:text-gray-600">
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </button>
        </div>
    </div>

    <div class="grid grid-cols-7 gap-x-1 gap-y-2 text-center">
        @foreach (['S', 'M', 'T', 'W', 'T', 'F', 'S'] as $day)
            <div wire:key="day-{{ $day }}" class="text-[10px] font-bold text-gray-400 uppercase py-2">{{ $day }}</div>
        @endforeach

        @for ($i = 0; $i < $data['startDayOfWeek']; $i++)
            <div wire:key="empty-{{ $i }}"></div>
        @endfor

        @for ($day = 1; $day <= $data['daysInMonth']; $day++)
            @php
                // Cek apakah tanggal ini dipilih
                $thisDate = \Carbon\Carbon::createFromDate($currentYear, $currentMonth, $day)->format('Y-m-d');
                $isActive = $selectedDate === $thisDate;
            @endphp

            <div wire:key="date-{{ $thisDate }}" class="flex items-center justify-center aspect-square">
                <button type="button" wire:click="selectDate({{ $day }})"  wire:key="date-{{ $thisDate }}"
                    class="
                        w-8 h-8 text-xs font-semibold rounded-full flex items-center justify-center transition-all
                        {{ $isActive ? 'bg-blue-500 text-white shadow-md scale-110' : 'text-gray-700 hover:bg-gray-100' }}
                    ">
                    {{ $day }}
                </button>
            </div>
        @endfor
    </div>
</x-filament::section>
