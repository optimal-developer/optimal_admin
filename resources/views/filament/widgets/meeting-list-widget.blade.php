<x-filament::section class="rounded-4xl! border-none shadow-sm h-full">

    <h3 class="font-bold text-gray-800 mb-4">Schedule for {{ $displayDate }}</h3>

    <div class="space-y-6">

        @forelse($meetings as $key => $meeting)
            <div class="flex gap-4 items-start" wire:key="meeting-{{ $key }}">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-sm {{ $meeting['color'] }}">
                    {{ $meeting['avatar'] }}
                </div>

                <div>
                    <h4 class="font-bold text-gray-900 text-sm">{{ $meeting['title'] }}</h4>

                    <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                        <x-heroicon-o-calendar class="w-3 h-3"/>{{ $displayDate }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                        <x-heroicon-o-clock class="w-3 h-3"/> {{ $meeting['time'] }}
                    </p>

                    <div class="flex -space-x-2 mt-3">
                        <img class="w-6 h-6 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?u={{ rand(1,100) }}">
                        <img class="w-6 h-6 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?u={{ rand(1,100) }}">
                        <div class="w-6 h-6 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-[8px] font-bold text-gray-500">+3</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-8">
                <div class="bg-gray-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                    <x-heroicon-o-calendar-days class="w-6 h-6 text-gray-400"/>
                </div>
                <p class="text-gray-500 text-sm">No meetings scheduled.</p>
                <button class="text-blue-500 text-xs font-bold mt-2 hover:underline">+ Add Schedule</button>
            </div>
        @endforelse

    </div>
</x-filament::section>
