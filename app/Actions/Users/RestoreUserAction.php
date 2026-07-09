<?php

namespace App\Actions\Users;

use App\Models\User;

class RestoreUserAction
{
    public function execute(User $user): User
    {
        $user->restore();

        return $user->fresh(['roles', 'permissions']);
    }
}
