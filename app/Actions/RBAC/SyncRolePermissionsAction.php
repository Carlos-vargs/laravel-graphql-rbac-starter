<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Role;

class SyncRolePermissionsAction
{
    /** @param list<string> $permissions */
    public function execute(Role $role, array $permissions): Role
    {
        $role->syncPermissions($permissions);

        return $role->fresh('permissions');
    }
}
