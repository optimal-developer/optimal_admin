<div class="flex items-center gap-4 text-gray-400">
    <div class="flex items-center gap-1">
        <x-heroicon-o-chat-bubble-left class="w-4 h-4" />
        <span class="text-xs font-medium">{{ $getRecord()->comments_count ?? 0 }}</span>
    </div>
    <div class="flex items-center gap-1">
        <x-heroicon-o-paper-clip class="w-4 h-4" />
        <span class="text-xs font-medium">{{ $getRecord()->attachments_count ?? 0 }}</span>
    </div>
</div>
