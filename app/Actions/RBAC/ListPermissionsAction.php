<?php

namespace App\Actions\RBAC;

use Spatie\Permission\Models\Permission;

class ListPermissionsAction
{
    /** @return array{data:mixed,paginatorInfo:array<string, mixed>} */
    public function execute(int $first = 50, int $page = 1): array
    {
        $paginator = Permission::query()->latest('id')->paginate($first, ['*'], 'page', $page);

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
