<?php

declare(strict_types=1);

namespace App\Payments\Application\Results;

final readonly class OrderPaymentData
{
    public function __construct(
        public string $publicUuid,
        public int $amount,
        public string $currency,
    ) {}
}
