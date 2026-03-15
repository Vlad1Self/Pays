<?php

declare(strict_types=1);

namespace App\Orders\Application\Results;

final readonly class OrderItemData
{
    public function __construct(
        public int $id,
        public int $productId,
        public int $price,
        public int $quantity,
    ) {}
}
