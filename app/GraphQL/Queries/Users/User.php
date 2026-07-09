<?php

namespace App\GraphQL\Queries\Users;

use App\Actions\Users\GetUserAction;
use Illuminate\Support\Facades\Gate;

class User
{
    public function __construct(private readonly GetUserAction $user) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        $model = $this->user->execute((int) $args['id']);
        Gate::authorize('view', $model);

        return $model;
    }
}
