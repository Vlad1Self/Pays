<?php

declare(strict_types=1);

namespace App\Payments\Application\DTO;

final readonly class PayPaymentDTO
{
    public function __construct(
        public string $publicUuid,
    ) {}

    public static function fromPublicUuid(string $publicUuid): self
    {
        return new self($publicUuid);
    }
}
