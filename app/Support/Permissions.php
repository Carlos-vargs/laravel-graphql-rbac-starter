<?php

namespace App\Support;

final class Permissions
{
    public const ALL = [
        'users.view',
        'users.create',
        'users.update',
        'users.delete',
        'users.restore',
        'users.force-delete',
        'users.assign-roles',
        'users.assign-permissions',
        'roles.view',
        'roles.create',
        'roles.update',
        'roles.delete',
        'roles.assign-permissions',
        'permissions.view',
        'permissions.assign',
        'profile.view',
        'profile.update',
        'profile.change-password',
        'system.access',
    ];
}
