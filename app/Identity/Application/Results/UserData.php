<?php

declare(strict_types=1);

namespace App\Identity\Application\Results;

final class UserData
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['id'],
            (string) $data['name'],
            (string) $data['email'],
        );
    }
}
