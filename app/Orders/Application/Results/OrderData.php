<?php

declare(strict_types=1);

namespace App\Orders\Application\Results;

final readonly class OrderData
{
    public function __construct(
        public int $id,
        public ?int $userId,
        public string $publicUuid,
        public string $status,
        public int $totalAmount,
        public string $currency,
        public ?string $placedAt,
        public ?string $cancelledAt,
        public ?string $cancelReason,

        public array $items,
    ) {}
}
