<?php

namespace App\GraphQL\Mutations\Auth;

use App\Actions\Auth\ChangePasswordAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ChangePassword
{
    public function __construct(private readonly ChangePasswordAction $changePassword) {}

    public function __invoke(mixed $root, array $args): bool
    {
        Gate::authorize('profile.change-password');

        return $this->changePassword->execute(Auth::user(), $args['input']);
    }
}
