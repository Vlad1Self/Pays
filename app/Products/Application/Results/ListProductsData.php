<?php

namespace App\Products\Application\Results;

final readonly class ListProductsData
{

    public function __construct(
        public array $items,
        public int $limit,
        public int $offset,
        public int $total,
    ) {}
}
