<?php

declare(strict_types=1);

namespace App\Stock\Application\DTO;

final readonly class AdjustStockDTO
{
    public function __construct(
        public int $productId,
        public int $delta,
    ) {}

    public static function fromArray(int $productId, array $data): self
    {
        return new self(
            productId: $productId,
            delta: (int) ($data['delta'] ?? 0),
        );
    }
}
