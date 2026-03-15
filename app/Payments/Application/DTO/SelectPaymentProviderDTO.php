<?php

declare(strict_types=1);

namespace App\Payments\Application\DTO;

final readonly class SelectPaymentProviderDTO
{
    public function __construct(
        public string $publicUuid,
        public string $provider,
    ) {}

    public static function fromArray(string $publicUuid, array $data): self
    {
        return new self(
            publicUuid: $publicUuid,
            provider: (string) $data['provider'],
        );
    }
}
