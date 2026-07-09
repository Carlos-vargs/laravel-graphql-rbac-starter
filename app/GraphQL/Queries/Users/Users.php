<?php

namespace App\GraphQL\Queries\Users;

use App\Actions\Users\ListUsersAction;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class Users
{
    public function __construct(private readonly ListUsersAction $users) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        Gate::authorize('viewAny', User::class);

        return $this->users->execute($args['first'] ?? 15, $args['page'] ?? 1);
    }
}
