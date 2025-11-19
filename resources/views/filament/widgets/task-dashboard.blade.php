<x-filament::section class="p-0! overflow-hidden border-none shadow-none bg-transparent col-span-12 parent">
    <div class="flex flex-col gap-6 md:flex-row items-start">

        <div class="w-full md:w-2/3 flex flex-col gap-6">

            @livewire(\App\Filament\Widgets\TaskSummaryStats::class)

            @livewire(\App\Filament\Widgets\TaskActivityChart::class)

            @livewire(\App\Filament\Widgets\TimeTrackerWidget::class)

        </div>

        <div class="w-full md:w-1/3 flex flex-col gap-6">

            @livewire(\App\Filament\Widgets\CalendarWidget::class)

            @livewire(\App\Filament\Widgets\MeetingListWidget::class)

            @livewire(\App\Filament\Widgets\TopCategoryWidget::class)

        </div>
    </div>

    <div class="w-full mt-6">
        @livewire(\App\Filament\Widgets\MyTasksTable::class)
    </div>

</x-filament::section>
