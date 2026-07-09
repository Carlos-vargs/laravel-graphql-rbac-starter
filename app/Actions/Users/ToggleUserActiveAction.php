<?php

namespace App\Actions\Users;

use App\Models\User;

class ToggleUserActiveAction
{
    public function execute(User $user): User
    {
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return $user->fresh(['roles', 'permissions']);
    }
}
