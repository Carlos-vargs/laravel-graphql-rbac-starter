<?php

namespace App\Actions\Auth;

use App\Models\User;

class UpdateProfileAction
{
    /** @param array{name?:string,email?:string} $input */
    public function execute(User $user, array $input): User
    {
        $user->fill($input)->save();

        return $user->fresh(['roles', 'permissions']);
    }
}
