<?php

namespace App\Identity\Application\Results;

final class RegisterResult
{
    public function __construct(
        public readonly string $token,
        public readonly UserData $user,
    ) {}
}
