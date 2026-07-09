<?php

namespace App\Actions\Users;

use App\Models\User;

class SyncUserPermissionsAction
{
    /** @param list<string> $permissions */
    public function execute(User $user, array $permissions): User
    {
        $user->syncPermissions($permissions);

        return $user->fresh(['roles', 'permissions']);
    }
}
