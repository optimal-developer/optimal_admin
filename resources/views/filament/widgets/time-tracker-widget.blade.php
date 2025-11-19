<x-filament::section class="p-0! rounded-4xl! overflow-hidden shadow-sm border-none col-span-12">

    <div class="px-6 pt-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">Time Tracker</h3>
        <button class="text-gray-400 hover:text-gray-600">
            <x-heroicon-m-ellipsis-horizontal class="w-6 h-6"/>
        </button>
    </div>

    <div class="flex flex-col md:flex-row p-6 gap-8">

        <div
            class="w-full md:w-1/3 flex flex-col gap-6" wire:ignore
            x-data="{
                currentTime: new Date().toLocaleTimeString('en-GB', { hour12: false }),
                status: 'in', // 'in' atau 'out'
                timer: null,
                init() {
                    this.timer = setInterval(() => {
                        this.currentTime = new Date().toLocaleTimeString('en-GB', { hour12: false });
                    }, 1000);
                }
            }"
        >
            <div class="bg-white border border-gray-100 rounded-3xl p-6 text-center shadow-sm relative overflow-hidden">
                <div class="text-4xl font-black text-gray-900 font-mono tracking-wider mb-6" x-text="currentTime">
                    00:00:00
                </div>

                <div class="bg-gray-100 p-1 rounded-full flex mb-6 relative">
                    <div
                        class="absolute top-1 bottom-1 w-[calc(50%-4px)] bg-white rounded-full shadow-sm transition-all duration-300 ease-out"
                        :class="status === 'in' ? 'left-1' : 'left-[calc(50%+4px)]'"
                    ></div>

                    <button
                        @click="status = 'in'"
                        class="flex-1 relative z-10 py-2 text-sm font-bold transition-colors rounded-full"
                        :class="status === 'in' ? 'text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                    >
                        In
                    </button>
                    <button
                        @click="status = 'out'"
                        class="flex-1 relative z-10 py-2 text-sm font-bold transition-colors rounded-full"
                        :class="status === 'out' ? 'text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                    >
                        Out
                    </button>
                </div>

                <div class="space-y-3">
                    <div class="bg-[#FFF0E6] p-3 rounded-2xl flex items-center gap-3">
                        <div class="bg-white p-2 rounded-full shrink-0">
                            <x-heroicon-o-clock class="w-4 h-4 text-orange-500"/>
                        </div>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-500 font-semibold uppercase tracking-wide">Worked Hours</p>
                            <p class="text-sm font-bold text-gray-900">150 hours</p>
                        </div>
                    </div>

                    <div class="bg-[#E0F2FE] p-3 rounded-2xl flex items-center gap-3">
                        <div class="bg-white p-2 rounded-full shrink-0">
                            <x-heroicon-o-pause class="w-4 h-4 text-blue-500"/>
                        </div>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-500 font-semibold uppercase tracking-wide">Break Time</p>
                            <p class="text-sm font-bold text-gray-900">56 hours</p>
                        </div>
                    </div>

                     <div class="bg-[#FEF9C3] p-3 rounded-2xl flex items-center gap-3">
                        <div class="bg-white p-2 rounded-full shrink-0">
                            <x-heroicon-o-fire class="w-4 h-4 text-yellow-500"/>
                        </div>
                        <div class="text-left leading-tight">
                            <p class="text-[10px] text-gray-500 font-semibold uppercase tracking-wide">Overtime Hours</p>
                            <p class="text-sm font-bold text-gray-900">13 hours</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full md:w-2/3 flex flex-col justify-between">
            <div class="flex justify-between items-end mb-4 pl-2">
                <div class="text-gray-400 text-xs">500h</div>
                <div class="text-gray-400 text-xs">400h</div>
                <div class="text-gray-400 text-xs">300h</div>
                <div class="text-gray-400 text-xs">200h</div>
                <div class="text-gray-400 text-xs">100h</div>
                <div class="text-gray-400 text-xs">0h</div>
            </div>

            <div class="flex-1 flex items-end justify-between gap-4 h-64 relative">
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none z-0">
                    <div class="border-t border-gray-100 w-full h-0"></div>
                    <div class="border-t border-gray-100 w-full h-0"></div>
                    <div class="border-t border-gray-100 w-full h-0"></div>
                    <div class="border-t border-gray-100 w-full h-0"></div>
                    <div class="border-t border-gray-100 w-full h-0"></div>
                    <div class="border-b border-gray-100 w-full h-0"></div>
                </div>

                @php
                    // Data Dummy: [Bulan, Tinggi1 (Peach), Tinggi2 (Yellow), Tinggi3 (Blue)]
                    $chartData = [
                        ['Jan', 30, 45, 20],
                        ['Feb', 40, 30, 50],
                        ['Mar', 55, 60, 35], // Highlighted in design
                        ['Apr', 25, 40, 30],
                        ['May', 45, 20, 60],
                        ['Jun', 60, 50, 40],
                    ];
                @endphp

                @foreach($chartData as $key => $data)
                    <div wire:key="chart-item-{{ $key }}" class="relative z-10 flex flex-col items-center gap-2 w-full h-full justify-end group">
                        <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-800 text-white text-xs py-1 px-2 rounded mb-2 whitespace-nowrap z-20">
                            {{ $data[0] }}: Total 120h
                        </div>

                        <div class="flex items-end gap-1 w-full justify-center h-full">
                            <div style="height: {{ $data[1] }}%" class="w-3 bg-taskie-peach rounded-full opacity-80 hover:opacity-100 transition-all hover:scale-y-110 origin-bottom"></div>
                            <div style="height: {{ $data[2] }}%" class="w-3 bg-taskie-yellow rounded-full opacity-80 hover:opacity-100 transition-all hover:scale-y-110 origin-bottom shadow-[0_0_15px_rgba(253,241,151,0.5)]"></div>
                             <div style="height: {{ $data[3] }}%" class="w-3 bg-taskie-blue rounded-full opacity-80 hover:opacity-100 transition-all hover:scale-y-110 origin-bottom"></div>
                        </div>

                        <span class="text-xs font-medium text-gray-400 mt-2">{{ $data[0] }}</span>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</x-filament::section>
