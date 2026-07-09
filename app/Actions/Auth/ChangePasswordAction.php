<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ChangePasswordAction
{
    /** @param array{current_password:string,password:string} $input */
    public function execute(User $user, array $input): bool
    {
        if (! Hash::check($input['current_password'], $user->password)) {
            throw ValidationException::withMessages(['current_password' => ['The current password is invalid.']]);
        }

        $user->forceFill(['password' => $input['password']])->save();

        return true;
    }
}
