<?php

namespace App\GraphQL\Mutations\Auth;

use App\Actions\Auth\LogoutAction;
use Illuminate\Support\Facades\Auth;

class Logout
{
    public function __construct(private readonly LogoutAction $logout) {}

    public function __invoke(): bool
    {
        return $this->logout->execute(Auth::user());
    }
}
