<?php

namespace App\GraphQL\Queries\Roles;

use App\Actions\RBAC\ListRolesAction;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

class Roles
{
    public function __construct(private readonly ListRolesAction $roles) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        Gate::authorize('viewAny', Role::class);

        return $this->roles->execute($args['first'] ?? 15, $args['page'] ?? 1);
    }
}
