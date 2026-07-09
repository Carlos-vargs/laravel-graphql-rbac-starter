<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Role;

class ListRolesAction
{
    /** @return array{data:mixed,paginatorInfo:array<string, mixed>} */
    public function execute(int $first = 15, int $page = 1): array
    {
        $paginator = Role::query()->with('permissions')->latest('id')->paginate($first, ['*'], 'page', $page);

        return [
            'data' => $paginator->items(),
            'paginatorInfo' => [
                'currentPage' => $paginator->currentPage(),
                'lastPage' => $paginator->lastPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
                'hasMorePages' => $paginator->hasMorePages(),
            ],
        ];
    }
}
