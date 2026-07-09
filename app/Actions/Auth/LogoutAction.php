<?php

namespace App\Actions\Auth;

use App\Models\User;

class LogoutAction
{
    public function execute(User $user): bool
    {
        $token = $user->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        return true;
    }
}
