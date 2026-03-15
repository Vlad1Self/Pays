<?php

declare(strict_types=1);

namespace App\Identity\Application\Contracts;

use App\Identity\Models\User;

interface TokenManagerContract
{
    public function issue(User $user, ?string $tokenName = null): string;

    public function revokeCurrent(User $user): void;

    public function revokeAll(User $user): void;
}
