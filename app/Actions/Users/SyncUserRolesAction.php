<?php

namespace App\Actions\Users;

use App\Models\User;

class SyncUserRolesAction
{
    /** @param list<string> $roles */
    public function execute(User $user, array $roles): User
    {
        $user->syncRoles($roles);

        return $user->fresh(['roles', 'permissions']);
    }
}
