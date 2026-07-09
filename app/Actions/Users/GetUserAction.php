<?php

namespace App\Actions\Users;

use App\Models\User;

class GetUserAction
{
    public function execute(int $id): User
    {
        return User::withTrashed()->with(['roles', 'permissions'])->findOrFail($id);
    }
}
