<?php

namespace App\GraphQL\Queries\Roles;

use App\Actions\RBAC\GetRoleAction;
use Illuminate\Support\Facades\Gate;

class Role
{
    public function __construct(private readonly GetRoleAction $role) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        $model = $this->role->execute((int) $args['id']);
        Gate::authorize('view', $model);

        return $model;
    }
}
