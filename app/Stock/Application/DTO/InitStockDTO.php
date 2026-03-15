<?php

namespace App\Stock\Application\DTO;

final readonly class InitStockDTO
{
    public function __construct(
        public int $productId,
    ) {}
}
