<?php

declare(strict_types=1);

namespace App\Orders\Application\DTO;

final readonly class CreateOrderDTO
{
    public function __construct(
        public ?int $userId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
        );
    }
}
