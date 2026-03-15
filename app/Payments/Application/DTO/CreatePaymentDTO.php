<?php

declare(strict_types=1);

namespace App\Payments\Application\DTO;

final readonly class CreatePaymentDTO
{
    public function __construct(
        public ?string $provider,
        public ?array $meta,
        public string $orderPublicUuid,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            provider: isset($data['provider']) ? (string) $data['provider'] : null,
            meta: isset($data['meta']) ? (array) $data['meta'] : null,
            orderPublicUuid: (string) $data['order_public_uuid'],
        );
    }
}
