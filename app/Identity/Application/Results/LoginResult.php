<?php

namespace App\Identity\Application\Results;

final class LoginResult
{
    public function __construct(
        public readonly string $token,
        public readonly UserData $user,
    ) {}
}
