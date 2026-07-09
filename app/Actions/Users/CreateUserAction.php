<?php

namespace App\Actions\Users;

use App\Models\User;

class CreateUserAction
{
    /** @param array{name:string,email:string,password:string,is_active?:bool} $input */
    public function execute(array $input): User
    {
        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'is_active' => $input['is_active'] ?? true,
        ])->load(['roles', 'permissions']);
    }
}
