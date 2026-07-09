<?php

namespace App\GraphQL\Queries\Permissions;

use App\Actions\RBAC\ListPermissionsAction;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;

class Permissions
{
    public function __construct(private readonly ListPermissionsAction $permissions) {}

    public function __invoke(mixed $root, array $args): mixed
    {
        Gate::authorize('viewAny', Permission::class);

        return $this->permissions->execute($args['first'] ?? 50, $args['page'] ?? 1);
    }
}
