<x-filament::section class="p-0! overflow-hidden border-none shadow-none bg-white col-span-12">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Task Summary</h2>
            <p class="text-sm text-gray-500">Add new task and manage all of project</p>
        </div>
        <button class="flex items-center gap-2 bg-[var(--taskie-peach)] text-gray-800 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-orange-100 transition">
            <x-heroicon-m-plus class="w-4 h-4" />
            Add New Task
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-[var(--taskie-peach)] p-6 rounded-4xl relative h-48 flex flex-col justify-between group hover:scale-[1.02] transition-transform duration-300">
            <div class="bg-white/40 w-10 h-10 rounded-full flex items-center justify-center backdrop-blur-sm">
                <x-heroicon-o-inbox-stack class="w-5 h-5 text-gray-800"/>
            </div>
            <div>
                <h3 class="text-4xl font-extrabold text-gray-900 mb-1">32</h3>
                <p class="text-gray-800 font-medium">Upcoming</p>
                <span class="text-xs text-gray-600">Task</span>
            </div>
            <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-20">
                 <x-heroicon-s-inbox-stack class="w-24 h-24 text-white"/>
            </div>
        </div>

        <div class="bg-[var(--taskie-blue)] p-6 rounded-4xl relative h-48 flex flex-col justify-between group hover:scale-[1.02] transition-transform duration-300">
            <div class="bg-white/40 backdrop-blur-md border border-white/20 w-10 h-10 rounded-full flex items-center justify-center">
                <x-heroicon-o-arrow-path class="w-5 h-5 text-gray-800"/>
            </div>
            <div>
                <h3 class="text-4xl font-extrabold text-gray-900 mb-1">64</h3>
                <p class="text-gray-800 font-medium">In Progress</p>
                <span class="text-xs text-gray-600">Task</span>
            </div>
             <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-20">
                 <x-heroicon-s-chart-bar class="w-24 h-24 text-white"/>
            </div>
        </div>

        <div class="bg-[var(--taskie-yellow)] p-6 rounded-4xl relative h-48 flex flex-col justify-between group hover:scale-[1.02] transition-transform duration-300">
            <div class="bg-white/40 backdrop-blur-md border border-white/20 w-10 h-10 rounded-full flex items-center justify-center">
                <x-heroicon-o-check-badge class="w-5 h-5 text-gray-800"/>
            </div>
            <div>
                <h3 class="text-4xl font-extrabold text-gray-900 mb-1">105</h3>
                <p class="text-gray-800 font-medium">Completed</p>
                 <span class="text-xs text-gray-600">Task</span>
            </div>
             <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-20">
                 <x-heroicon-s-check-circle class="w-24 h-24 text-white"/>
            </div>
        </div>

    </div>
</x-filament::section>
