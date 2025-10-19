<x-filament-panels::page>
    <form wire:submit.prevent="save">
        <div class="space-y-6">
            @foreach ($permissions->groupBy('group') as $group => $permissionGroup)
                <x-filament::section :heading="$group" collapsible class="mb-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Permission</th>
                                    @foreach ($roles as $role)
                                        <th scope="col" class="px-6 py-3 text-center">{{ $role->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissionGroup as $permission)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $permission->title }}
                                            <p class="text-xs font-normal text-gray-500 dark:text-gray-400">{{ $permission->description }}</p>
                                        </th>
                                        @foreach ($roles as $role)
                                            <td class="px-6 py-4 text-center">
                                                <x-filament::input.checkbox
                                                    wire:model.defer="rolePermissions.{{ $role->id }}.{{ $permission->id }}" />
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-filament::section>
            @endforeach

            <div>
                <x-filament::button type="submit">
                    Save Changes
                </x-filament::button>
            </div>
        </div>
    </form>
</x-filament-panels::page>
