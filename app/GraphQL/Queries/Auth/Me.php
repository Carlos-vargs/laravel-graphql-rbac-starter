<?php

namespace App\GraphQL\Queries\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class Me
{
    public function __invoke(): mixed
    {
        Gate::authorize('profile.view');

        return Auth::user()?->load(['roles', 'permissions']);
    }
}
