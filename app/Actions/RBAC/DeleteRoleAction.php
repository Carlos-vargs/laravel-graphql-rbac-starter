<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Role;

class DeleteRoleAction
{
    public function execute(Role $role): bool
    {
        return (bool) $role->delete();
    }
}
