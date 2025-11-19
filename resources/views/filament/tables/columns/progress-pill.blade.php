@php
    $progress = $getRecord()->progress;
    // Logika warna dinamis
    $colorClass = match(true) {
        $progress >= 100 => 'bg-green-500',
        $progress >= 50  => 'bg-blue-400',
        default          => 'bg-orange-400',
    };

    $bgClass = match(true) {
        $progress >= 100 => 'bg-green-100',
        $progress >= 50  => 'bg-blue-100',
        default          => 'bg-orange-100',
    };
@endphp

<div class="flex items-center gap-3 w-full max-w-[140px]">
    <div class="flex-1 h-2.5 {{ $bgClass }} rounded-full overflow-hidden">
        <div
            class="h-full rounded-full {{ $colorClass }} transition-all duration-500 ease-out"
            style="width: {{ $progress }}%"
        ></div>
    </div>
    <span class="text-xs font-bold text-gray-600 min-w-[30px] text-right">{{ $progress }}%</span>
</div>
