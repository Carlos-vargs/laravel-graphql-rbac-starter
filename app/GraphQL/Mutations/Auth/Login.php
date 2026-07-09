<?php

namespace App\GraphQL\Mutations\Auth;

use App\Actions\Auth\LoginAction;

class Login
{
    public function __construct(private readonly LoginAction $login) {}

    public function __invoke(mixed $root, array $args): array
    {
        return $this->login->execute($args['input']);
    }
}
