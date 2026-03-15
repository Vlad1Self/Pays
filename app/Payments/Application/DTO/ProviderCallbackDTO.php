<?php

declare(strict_types=1);

namespace App\Payments\Application\DTO;

final readonly class ProviderCallbackDTO
{
    public function __construct(
        public string $publicUuid,
        public string $status,
        public ?string $provider,
        public ?string $providerReference,
        public ?array $payload,
    ) {}

    public static function fromArray(string $publicUuid, array $data): self
    {
        return new self(
            publicUuid: $publicUuid,
            status: (string) $data['status'],
            provider: isset($data['provider']) ? (string) $data['provider'] : null,
            providerReference: isset($data['provider_reference']) ? (string) $data['provider_reference'] : null,
            payload: isset($data['payload']) ? (array) $data['payload'] : null,
        );
    }
}
