<?php

declare(strict_types=1);

namespace App\Identity\Application\Handlers;

use App\Identity\Application\Contracts\TokenManagerContract;
use App\Identity\Models\User;

final class LogoutHandler
{
    public function __construct(
        private readonly TokenManagerContract $tokens,
    ) {}

    public function handle(User $user): void
    {
        $this->tokens->revokeCurrent($user);
    }
}
