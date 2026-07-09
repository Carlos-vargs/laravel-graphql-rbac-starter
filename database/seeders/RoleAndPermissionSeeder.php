<?php

namespace Database\Seeders;

use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permissions::ALL as $permission) {
            Permission::findOrCreate($permission, 'sanctum');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superAdmin = Role::findOrCreate('super-admin', 'sanctum');
        $admin = Role::findOrCreate('admin', 'sanctum');
        Role::findOrCreate('user', 'sanctum');

        $superAdmin->syncPermissions(Permissions::ALL);
        $admin->syncPermissions(array_filter(
            Permissions::ALL,
            fn (string $permission): bool => $permission !== 'users.force-delete'
        ));
    }
}
