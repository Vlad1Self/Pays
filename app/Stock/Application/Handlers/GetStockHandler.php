<?php

declare(strict_types=1);

namespace App\Stock\Application\Handlers;

use App\Stock\Application\Contracts\StockRepositoryContract;
use App\Stock\Application\Exceptions\StockNotFound;
use App\Stock\Application\Results\StockData;

final class GetStockHandler
{
    public function __construct(
        private readonly StockRepositoryContract $stocks,
    ) {}

    public function handle(int $productId): StockData
    {
        $stock = $this->stocks->getDataByProductId($productId);

        if ($stock === null) {
            throw new StockNotFound($productId);
        }

        return $stock;
    }
}
