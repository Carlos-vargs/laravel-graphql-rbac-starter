<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Role;

class CreateRoleAction
{
    /** @param array{name:string,guard_name?:string|null} $input */
    public function execute(array $input): Role
    {
        return Role::create([
            'name' => $input['name'],
            'guard_name' => $input['guard_name'] ?? 'sanctum',
        ])->load('permissions');
    }
}
