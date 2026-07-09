<?php

namespace App\Actions\Users;

use App\Models\User;

class ListUsersAction
{
    /** @return array{data:mixed,paginatorInfo:array<string, mixed>} */
    public function execute(int $first = 15, int $page = 1): array
    {
        $paginator = User::query()
            ->with(['roles', 'permissions'])
            ->withTrashed()
            ->latest('id')
            ->paginate($first, ['*'], 'page', $page);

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
