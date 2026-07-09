<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Role;

class GetRoleAction
{
    public function execute(int $id): Role
    {
        return Role::with('permissions')->findOrFail($id);
    }
}
