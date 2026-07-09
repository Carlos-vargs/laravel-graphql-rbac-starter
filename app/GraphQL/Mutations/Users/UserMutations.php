<?php

namespace App\GraphQL\Mutations\Users;

use App\Actions\Users\CreateUserAction;
use App\Actions\Users\DeleteUserAction;
use App\Actions\Users\GetUserAction;
use App\Actions\Users\RestoreUserAction;
use App\Actions\Users\SyncUserPermissionsAction;
use App\Actions\Users\SyncUserRolesAction;
use App\Actions\Users\ToggleUserActiveAction;
use App\Actions\Users\UpdateUserAction;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class UserMutations
{
    public function __construct(
        private readonly GetUserAction $getUser,
        private readonly CreateUserAction $createUser,
        private readonly UpdateUserAction $updateUser,
        private readonly DeleteUserAction $deleteUser,
        private readonly RestoreUserAction $restoreUser,
        private readonly ToggleUserActiveAction $toggleUserActive,
        private readonly SyncUserRolesAction $syncUserRoles,
        private readonly SyncUserPermissionsAction $syncUserPermissions,
    ) {}

    public function create(mixed $root, array $args): User
    {
        Gate::authorize('create', User::class);

        return $this->createUser->execute($args['input']);
    }

    public function update(mixed $root, array $args): User
    {
        $user = $this->getUser->execute((int) $args['id']);
        Gate::authorize('update', $user);

        return $this->updateUser->execute($user, $args['input']);
    }

    public function delete(mixed $root, array $args): bool
    {
        $user = $this->getUser->execute((int) $args['id']);
        Gate::authorize('delete', $user);

        return $this->deleteUser->execute($user);
    }

    public function restore(mixed $root, array $args): User
    {
        $user = $this->getUser->execute((int) $args['id']);
        Gate::authorize('restore', $user);

        return $this->restoreUser->execute($user);
    }

    public function toggleActive(mixed $root, array $args): User
    {
        $user = $this->getUser->execute((int) $args['id']);
        Gate::authorize('update', $user);

        return $this->toggleUserActive->execute($user);
    }

    public function syncRoles(mixed $root, array $args): User
    {
        $user = $this->getUser->execute((int) $args['id']);
        Gate::authorize('assignRoles', $user);

        return $this->syncUserRoles->execute($user, $args['roles']);
    }

    public function syncPermissions(mixed $root, array $args): User
    {
        $user = $this->getUser->execute((int) $args['id']);
        Gate::authorize('assignPermissions', $user);

        return $this->syncUserPermissions->execute($user, $args['permissions']);
    }
}
