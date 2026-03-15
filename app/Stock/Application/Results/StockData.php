<?php

namespace App\Stock\Application\Results;

final readonly class StockData
{
    public function __construct(
        public int $id,
        public int $productId,
        public int $quantity,
        public int $version,
    ) {}
}
