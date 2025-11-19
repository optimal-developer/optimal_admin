<x-filament-panels::page>
    {{-- Header Widgets --}}
    <x-filament-widgets::widgets
        :widgets="$this->getHeaderWidgets()"
        :columns="$this->getHeaderWidgetsColumns()"
    />

    {{-- Letakkan widget lain di sini nanti --}}

</x-filament-panels::page>
