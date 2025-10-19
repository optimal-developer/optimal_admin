<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class RolesAndPermissions extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-lock-closed';
    protected string $view = 'filament.pages.roles-and-permissions';
    protected static ?string $title = 'Roles & Permissions';
    protected static string | \UnitEnum | null $navigationGroup = 'Admin Management';

    public $roles;
    public $permissions;
    public $rolePermissions = [];

    public function mount(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->roles = Role::get();
        $this->permissions = Permission::orderBy('group')->get();

        $allPermissions = $this->permissions;

        foreach ($this->roles as $role) {
            foreach ($allPermissions as $permission) {
                // Using name is a robust workaround for potential object-related issues.
                $this->rolePermissions[$role->id][$permission->id] = $role->hasPermissionTo($permission->name);
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Changes')
                ->action('save'),
        ];
    }

    public function save()
    {
        foreach ($this->rolePermissions as $roleId => $permissions) {
            $role = Role::find($roleId);
            if($role) {
                $permissionIds = collect($permissions)->filter(fn ($val) => $val)->keys();
                $role->syncPermissions($permissionIds);
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Notification::make()
            ->title('Permissions updated successfully')
            ->success()
            ->send();
    }
}