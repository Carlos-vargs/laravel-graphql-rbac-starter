<?php

namespace App\GraphQL\Mutations\Roles;

use App\Actions\RBAC\CreateRoleAction;
use App\Actions\RBAC\DeleteRoleAction;
use App\Actions\RBAC\GetRoleAction;
use App\Actions\RBAC\SyncRolePermissionsAction;
use App\Actions\RBAC\UpdateRoleAction;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

class RoleMutations
{
    public function __construct(
        private readonly GetRoleAction $getRole,
        private readonly CreateRoleAction $createRole,
        private readonly UpdateRoleAction $updateRole,
        private readonly DeleteRoleAction $deleteRole,
        private readonly SyncRolePermissionsAction $syncRolePermissions,
    ) {}

    public function create(mixed $root, array $args): Role
    {
        Gate::authorize('create', Role::class);

        return $this->createRole->execute($args['input']);
    }

    public function update(mixed $root, array $args): Role
    {
        $role = $this->getRole->execute((int) $args['id']);
        Gate::authorize('update', $role);

        return $this->updateRole->execute($role, $args['input']);
    }

    public function delete(mixed $root, array $args): bool
    {
        $role = $this->getRole->execute((int) $args['id']);
        Gate::authorize('delete', $role);

        return $this->deleteRole->execute($role);
    }

    public function syncPermissions(mixed $root, array $args): Role
    {
        $role = $this->getRole->execute((int) $args['id']);
        Gate::authorize('assignPermissions', $role);

        return $this->syncRolePermissions->execute($role, $args['permissions']);
    }
}
