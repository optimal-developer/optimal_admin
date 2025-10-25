<x-filament-panels::page>
    <form wire:submit.prevent="save" x-data="{
        toggleAll(event, roleId, modelName) {
                const isChecked = event.target.checked;
                const checkboxes = document.querySelectorAll(`.permission-checkbox-role-${roleId}-model-${modelName}`);
                checkboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                    @this.set(checkbox.getAttribute('wire:model.defer'), isChecked, false);
                });
                event.target.indeterminate = false;
            },
            updateSelectAllState(roleId, modelName) {
                const modelCheckboxes = document.querySelectorAll(`.permission-checkbox-role-${roleId}-model-${modelName}`);
                const selectAllCheckbox = document.querySelector(`#select-all-role-${roleId}-model-${modelName}`);
    
                if (!selectAllCheckbox || modelCheckboxes.length === 0) return;
    
                const total = modelCheckboxes.length;
                const checkedCount = Array.from(modelCheckboxes).filter(cb => cb.checked).length;
    
                if (checkedCount === total) {
                    selectAllCheckbox.checked = true;
                    selectAllCheckbox.indeterminate = false;
                } else if (checkedCount === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                } else {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = true;
                }
            }
    }">
        <div class="space-y-6">
            @foreach ($permissions->groupBy('group') as $group => $permissionGroup)
                <x-filament::section :heading="$group" collapsible>
                    @foreach ($permissionGroup->groupBy('model_name') as $modelName => $modelPermissions)
                        <div class="mb-6 rounded-xl border border-gray-200 dark:border-gray-700">
                            <div class="bg-gray-50 px-4 py-2 font-semibold dark:bg-gray-800 rounded-t-xl">
                                {{ $modelName }}
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
                                    x-init="() => {
                                        setTimeout(() => {
                                            @foreach($roles as $role)
                                            updateSelectAllState({{ $role->id }}, '{{ \Illuminate\Support\Str::slug($modelName) }}');
                                            @endforeach
                                        }, 50);
                                    }">
                                    <thead class="text-xs text-gray-700 uppercase dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">Permission</th>
                                            @foreach ($roles as $role)
                                                <th scope="col" class="px-6 py-3 text-center">

                                                    <div
                                                        class="mt-1 flex justify-center text-nowrap flex-nowrap items-center gap-2">
                                                        <x-filament::input.checkbox
                                                            id="select-all-role-{{ $role->id }}-model-{{ \Illuminate\Support\Str::slug($modelName) }}"
                                                            @click="toggleAll(event, {{ $role->id }}, '{{ \Illuminate\Support\Str::slug($modelName) }}')"
                                                            title="Select/Deselect All for {{ $modelName }}" /><span>{{ $role->name }}</span>
                                                    </div>
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($modelPermissions as $permission)
                                            <tr class="border-t dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    {{ $permission->title }}
                                                    <p class="text-xs font-normal text-gray-500 dark:text-gray-400">
                                                        {{ $permission->description }}</p>
                                                </th>
                                                @foreach ($roles as $role)
                                                    <td class="px-6 py-4 text-center">
                                                        <x-filament::input.checkbox
                                                            wire:model.defer="rolePermissions.{{ $role->id }}.{{ $permission->id }}"
                                                            class="permission-checkbox-role-{{ $role->id }}-model-{{ \Illuminate\Support\Str::slug($modelName) }}"
                                                            @click="updateSelectAllState({{ $role->id }}, '{{ \Illuminate\Support\Str::slug($modelName) }}')" />
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </x-filament::section>
            @endforeach

            <div>
                <x-filament::button type="submit">
                    Simpan Perubahan
                </x-filament::button>
            </div>
        </div>
    </form>
</x-filament-panels::page>
