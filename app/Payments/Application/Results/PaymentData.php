<?php

declare(strict_types=1);

namespace App\Payments\Application\Results;

final readonly class PaymentData
{
    public function __construct(
        public int $id,
        public string $publicUuid,
        public int $amount,
        public string $currency,
        public string $status,
        public ?string $provider,
        public ?string $providerReference,
        public string $orderPublicUuid,
    ) {}
}
