<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Contracts\Auth\Authenticatable;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class RolesAndPermissions extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-lock-closed';
    protected string $view = 'filament.pages.roles-and-permissions';
    protected static ?string $title = 'Roles & Permissions';
    protected static ?string $pageTitle = 'Roles & Permissions';
    protected  ?string $subheading = 'Manage roles and permissions for your users.';
    protected static string | \UnitEnum | null $navigationGroup = 'Admin Management';

    public $roles;
    public $permissions;
    public $rolePermissions = [];

    public static function canAccess(): bool
    {
        /** @var Authenticatable $user */
        $user = auth('web')->user();

        // Hanya user dengan role 'superadmin' yang bisa mengakses halaman ini.
        return $user->hasRole('Super Admin');
    }

    public function mount(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->roles = Role::get();
        $this->permissions = Permission::orderBy('group')->get()->map(function ($permission) {
            $parts = explode(' ', $permission->name);
            $permission->model_name = $parts[1] ?? ''; // Ambil nama model, fallback ke 'General'

            return $permission;
        });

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
        // Pastikan rolePermissions adalah array untuk menghindari error
        if (!is_array($this->rolePermissions)) {
            $this->rolePermissions = [];
        }

        // Loop melalui semua role yang ada di halaman
        foreach ($this->roles as $role) {
            // 1. Ambil semua izin yang dikirim dari form untuk role saat ini.
            $submittedPermissionsForRole = $this->rolePermissions[$role->id] ?? [];

            // 2. Filter untuk mendapatkan ID dari izin yang dicentang (nilainya true).
            $checkedPermissionIds = collect($submittedPermissionsForRole)
                ->filter(fn ($value) => $value === true)
                ->keys();

            // 3. Ambil nama-nama izin dari database berdasarkan ID yang dicentang.
            $permissionNames = Permission::whereIn('id', $checkedPermissionIds)->pluck('name');

            // 4. Sinkronkan izin. Ini akan menambahkan yang baru dan menghapus yang tidak dicentang.
            $role->syncPermissions($permissionNames);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Notification::make()
            ->title('Permissions updated successfully')
            ->success()
            ->send();

        // Redirect untuk me-refresh state komponen sepenuhnya
        return redirect(static::getUrl());
    }
}
