<?php

namespace App\Actions\Users;

use App\Models\User;

class UpdateUserAction
{
    /** @param array{name?:string,email?:string,password?:string,is_active?:bool} $input */
    public function execute(User $user, array $input): User
    {
        $user->fill(array_filter($input, fn ($value): bool => $value !== null))->save();

        return $user->fresh(['roles', 'permissions']);
    }
}
