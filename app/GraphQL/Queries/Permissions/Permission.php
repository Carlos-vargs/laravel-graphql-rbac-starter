<?php

namespace App\GraphQL\Queries\Permissions;

use App\Actions\RBAC\GetPermissionAction;
use Illuminate\Support\Facades\Gate;

class Permission
{
    public function __construct(private readonly GetPermissionAction $permission) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        $model = $this->permission->execute((int) $args['id']);
        Gate::authorize('view', $model);

        return $model;
    }
}
