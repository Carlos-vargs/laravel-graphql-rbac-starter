<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginAction
{
    /**
     * @param  array{email:string,password:string,device_name?:string|null}  $input
     * @return array{token:string,token_type:string,user:User}
     */
    public function execute(array $input): array
    {
        $user = User::where('email', $input['email'])->first();

        if (! $user || ! Hash::check($input['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are invalid.']]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages(['email' => ['This user account is inactive.']]);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        return [
            'token' => $user->createToken($input['device_name'] ?: 'api-token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user->fresh(['roles', 'permissions']),
        ];
    }
}
