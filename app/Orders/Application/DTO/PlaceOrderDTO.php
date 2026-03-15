<?php

declare(strict_types=1);

namespace App\Orders\Application\DTO;

final readonly class PlaceOrderDTO
{
    public function __construct(
        public string $publicUuid,
    ) {}

    public static function fromPublicUuid(string $publicUuid): self
    {
        return new self($publicUuid);
    }
}
