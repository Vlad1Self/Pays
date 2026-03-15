<?php

declare(strict_types=1);

namespace App\Products\Application\Handlers;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Application\Results\ListProductsData;

final class ListProductsHandler
{
    public function __construct(
        private readonly ProductRepositoryContract $products,
    ) {}

    public function handle(int $limit, int $offset): ListProductsData
    {
        $result = $this->products->getAll($limit, $offset);

        if ($result === null) {
            return new ListProductsData(
                items: [],
                limit: $limit,
                offset: $offset,
                total: 0,
            );
        }

        return $result;
    }
}
