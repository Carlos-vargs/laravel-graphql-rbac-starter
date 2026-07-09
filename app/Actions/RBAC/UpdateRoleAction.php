<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Role;

class UpdateRoleAction
{
    /** @param array{name?:string,guard_name?:string|null} $input */
    public function execute(Role $role, array $input): Role
    {
        $role->fill(array_filter($input, fn ($value): bool => $value !== null))->save();

        return $role->fresh('permissions');
    }
}
