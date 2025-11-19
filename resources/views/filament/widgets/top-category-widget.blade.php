<x-filament::section wire:ignore class="h-full w-full col-span-12">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-gray-800">Top 3 Category</h3>
        <button class="text-gray-400 hover:text-gray-600">
            <x-heroicon-m-ellipsis-horizontal class="w-6 h-6"/>
        </button>
    </div>

    <div class="flex items-center gap-4">

        <div class="relative w-32 h-32 shrink-0" wire:ignore>
            <canvas
                x-data="{
                    init() {
                        new Chart(this.$el, {
                            type: 'doughnut',
                            data: {
                                labels: ['Illustrations', 'UI Design', 'Icons'],
                                datasets: [{
                                    data: [67, 35, 15],
                                    backgroundColor: [
                                        '#FDF197', // Yellow
                                        '#FFD8C6', // Peach
                                        '#B5E4FA', // Blue
                                    ],
                                    borderWidth: 0,
                                    hoverOffset: 4,
                                    borderRadius: 20, // Membuat ujung chart bulat
                                    cutout: '75%',    // Membuat lubang tengah besar
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false }, // Sembunyikan legend bawaan
                                    tooltip: { enabled: true }
                                }
                            }
                        });
                    }
                }"
            ></canvas>

            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="bg-white shadow-sm border border-gray-100 w-10 h-10 rounded-full flex items-center justify-center">
                    <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-gray-700"/>
                </div>
            </div>
        </div>

        <div class="flex-1 space-y-3">

            <div class="flex items-center justify-between p-2 rounded-xl hover:bg-gray-50 transition">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#FDF197]"></span> <span class="font-bold text-gray-800 text-sm">67</span>
                    </div>
                    <p class="text-xs text-gray-500 ml-4">Illustrations</p>
                </div>
                <div class="bg-blue-50 text-blue-500 text-[10px] px-1.5 py-0.5 rounded font-medium">85%</div>
            </div>

            <div class="flex items-center justify-between p-2 rounded-xl hover:bg-gray-50 transition">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#FFD8C6]"></span> <span class="font-bold text-gray-800 text-sm">35</span>
                    </div>
                    <p class="text-xs text-gray-500 ml-4">UI Kits</p>
                </div>
                <div class="bg-red-50 text-red-500 text-[10px] px-1.5 py-0.5 rounded font-medium">15%</div>
            </div>

            <div class="flex items-center justify-between p-2 rounded-xl hover:bg-gray-50 transition">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#B5E4FA]"></span> <span class="font-bold text-gray-800 text-sm">15</span>
                    </div>
                    <p class="text-xs text-gray-500 ml-4">Icons</p>
                </div>
                 <div class="bg-gray-100 text-gray-500 text-[10px] px-1.5 py-0.5 rounded font-medium">5%</div>
            </div>

        </div>
    </div>
</x-filament::section>
