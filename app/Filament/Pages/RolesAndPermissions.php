<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissions extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-lock-closed';

    protected string $view = 'filament.pages.roles-and-permissions';

    protected static ?string $title = 'Roles & Permissions';

    protected static ?string $pageTitle = 'Roles & Permissions';

    protected ?string $subheading = 'Pengaturan hak akses untuk pengguna dengan berbagai peran dan izin.';

    protected static string|\UnitEnum|null $navigationGroup = 'Admin Management';

    public $roles;

    public $permissions;

    public $rolePermissions = [];

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|\Illuminate\Contracts\Auth\Authenticatable|null $user */
        $user = auth('web')->user();

        // Hanya user dengan role 'superadmin' yang bisa mengakses halaman ini.
        if (! $user || ! method_exists($user, 'hasRole')) {
            return false;
        }

        return $user->hasRole('Super Admin');
    }

    public function mount(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->roles = Role::get();
        $this->permissions = Permission::orderBy('group')->get()->map(function ($permission) {
            $parts = explode(' ', $permission->name);
            $action = $parts[0];
            $resourceName = implode(' ', array_slice($parts, 1));

            $translatedResourceName = $this->getTranslatedResourceName($resourceName);
            $translatedActionName = $this->getTranslatedActionName($action);

            $permission->group = $translatedResourceName;
            $permission->model_name = $translatedResourceName;
            $permission->title = "{$translatedActionName} {$translatedResourceName}";
            $permission->description = $this->generatePermissionDescription($translatedActionName, $translatedResourceName);

            return $permission;
        });

        $allPermissions = $this->permissions;

        foreach ($this->roles as $role) {
            foreach ($allPermissions as $permission) {
                $this->rolePermissions[$role->id][$permission->id] = $role->hasPermissionTo($permission->name);
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->action('save'),
        ];
    }

    public function getBreadcrumbs(): array
    {
        return [
            'index' => 'Roles & Permissions',
        ];
    }

    protected function getTranslatedResourceName(string $resourceName): string
    {
        return match ($resourceName) {
            'IsbnProgramTransaction' => 'Transaksi Program ISBN',
            'User' => 'Pengguna',
            'RoleWritter' => 'Penulis Peran',
            'ProgramPackages' => 'Paket Program',
            'PaymentMethod' => 'Metode Pembayaran',
            'PackageType' => 'Tipe Paket',
            'Menu' => 'Menu',
            'Member' => 'Anggota',
            'Major' => 'Jurusan',
            'LibraryType' => 'Tipe Perpustakaan',
            'IsbnType' => 'Tipe ISBN',
            'IsbnTopic' => 'Topik ISBN',
            'IsbnMedia' => 'Media ISBN',
            'IsbnBook' => 'Buku ISBN',
            'Institution' => 'Institusi',
            'IbsnPrograms' => 'Program IBSN',
            'GroupReading' => 'Grup Baca',
            'Book' => 'Buku',
            'BookWritter' => 'Penulis Buku',
            'BookStatus' => 'Status Buku',
            'BookPublisher' => 'Penerbit Buku',
            'BookCategories' => 'Kategori Buku',
            'Token' => 'Token',
            'Packages' => 'Paket',
            default => $resourceName,
        };
    }

    protected function getTranslatedActionName(string $action): string
    {
        return match ($action) {
            'view_any' => 'Lihat Daftar',
            'view' => 'Lihat Detail',
            'create' => 'Buat',
            'update' => 'Perbarui',
            'delete' => 'Hapus',
            'restore' => 'Pulihkan',
            'force_delete' => 'Hapus Permanen',
            default => Str::title(Str::replace('_', ' ', $action)),
        };
    }

    protected function generatePermissionDescription(string $translatedAction, string $translatedResource): string
    {
        return match ($translatedAction) {
            'Lihat Daftar' => "Mengizinkan pengguna untuk melihat daftar {$translatedResource}.",
            'Lihat Detail' => "Mengizinkan pengguna untuk melihat detail dari {$translatedResource}.",
            'Buat' => "Mengizinkan pengguna untuk membuat {$translatedResource} baru.",
            'Perbarui' => "Mengizinkan pengguna untuk memperbarui {$translatedResource}.",
            'Hapus' => "Mengizinkan pengguna untuk menghapus {$translatedResource}.",
            'Pulihkan' => "Mengizinkan pengguna untuk memulihkan {$translatedResource}.",
            'Hapus Permanen' => "Mengizinkan pengguna untuk menghapus permanen {$translatedResource}.",
            default => "Mengizinkan pengguna untuk {$translatedAction} {$translatedResource}.",
        };
    }

    public function save()
    {
        // Pastikan rolePermissions adalah array untuk menghindari error
        if (! is_array($this->rolePermissions)) {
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
