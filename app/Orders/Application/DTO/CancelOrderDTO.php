<?php

declare(strict_types=1);

namespace App\Orders\Application\DTO;

final readonly class CancelOrderDTO
{
    public function __construct(
        public string $publicUuid,
        public ?string $reason,
    ) {}

    public static function fromArray(string $publicUuid, array $data): self
    {
        return new self(
            publicUuid: $publicUuid,
            reason: isset($data['reason']) ? (string) $data['reason'] : null,
        );
    }
}
