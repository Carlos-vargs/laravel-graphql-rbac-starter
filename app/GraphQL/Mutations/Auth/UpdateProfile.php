<?php

namespace App\GraphQL\Mutations\Auth;

use App\Actions\Auth\UpdateProfileAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UpdateProfile
{
    public function __construct(private readonly UpdateProfileAction $updateProfile) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        Gate::authorize('profile.update');

        return $this->updateProfile->execute(Auth::user(), $args['input']);
    }
}
