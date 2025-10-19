<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Filament\Facades\Filament;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // --- Create Roles ---
        $roles = ['Super Admin', 'Admin', 'Writer'];
        foreach ($roles as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }

        // --- Generate Permissions from Filament Resources ---
        $this->generatePermissions();

        // --- Assign all permissions to Super Admin ---
        // Note: findOrCreate won't work here if the role has a different guard.
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole) {
            $superAdminRole->syncPermissions(Permission::all());
        }
    }

    private function generatePermissions()
    {
        $resources = Filament::getPanel('admin')->getResources();

        foreach ($resources as $resourceClass) {
            $this->createPermissionsForResource($resourceClass);
        }
    }

    private function createPermissionsForResource(string $resourceClass)
    {
        $group = method_exists($resourceClass, 'getNavigationGroup') ? $resourceClass::getNavigationGroup() : 'Other';

        // If resource belongs to a cluster, use the cluster's navigation group
        if (method_exists($resourceClass, 'getCluster') && $resourceClass::getCluster()) {
            $clusterClass = $resourceClass::getCluster();
            $group = $clusterClass::getNavigationGroup();
        }

        $modelName = class_basename($resourceClass::getModel());

        // Define actions with their Indonesian translations for title and description
        $actions = [
            'view_any' => ['title' => "Lihat Daftar {$modelName}", 'description' => "Mengizinkan pengguna untuk melihat daftar {$modelName}"],
            'view' => ['title' => "Lihat Detail {$modelName}", 'description' => "Mengizinkan pengguna untuk melihat detail dari {$modelName}"],
            'create' => ['title' => "Buat {$modelName}", 'description' => "Mengizinkan pengguna untuk membuat {$modelName} baru"],
            'update' => ['title' => "Perbarui {$modelName}", 'description' => "Mengizinkan pengguna untuk memperbarui {$modelName}"],
            'delete' => ['title' => "Hapus {$modelName}", 'description' => "Mengizinkan pengguna untuk menghapus {$modelName}"],
            'restore' => ['title' => "Pulihkan {$modelName}", 'description' => "Mengizinkan pengguna untuk memulihkan {$modelName}"],
            'force_delete' => ['title' => "Hapus Permanen {$modelName}", 'description' => "Mengizinkan pengguna untuk menghapus permanen {$modelName}"],
        ];

        foreach ($actions as $action => $details) {
            $permissionName = "{$action} {$modelName}";

            Permission::updateOrCreate(
                ['name' => $permissionName],
                [
                    'title' => $details['title'], // Add the title
                    'group' => $group,
                    'description' => $details['description'],
                    'guard_name' => 'web',
                ]
            );
        }
    }
}
