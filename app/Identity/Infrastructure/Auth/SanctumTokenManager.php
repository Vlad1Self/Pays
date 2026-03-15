<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Auth;

use App\Identity\Application\Contracts\TokenManagerContract;
use App\Identity\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

final class SanctumTokenManager implements TokenManagerContract
{
    public function __construct(
        private readonly string $defaultTokenName = 'api',
    ) {}

    public function issue(User $user, ?string $tokenName = null): string
    {
        $name = $tokenName ?: $this->defaultTokenName;

        return $user->createToken($name)->plainTextToken;
    }

    public function revokeCurrent(User $user): void
    {
        /** @var PersonalAccessToken|null $token */
        $token = $user->currentAccessToken();

        if ($token === null) {
            return;
        }

        $token->delete();
    }

    public function revokeAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
