<?php

declare(strict_types=1);

namespace App\Identity\Application\DTO;

final class RegisterDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            (string) $data['name'],
            (string) $data['email'],
            (string) $data['password'],
        );
    }
}
