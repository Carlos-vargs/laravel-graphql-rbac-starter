<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Permission;

class GetPermissionAction
{
    public function execute(int $id): Permission
    {
        return Permission::findOrFail($id);
    }
}
