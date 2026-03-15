<?php

declare(strict_types=1);

namespace App\Stock\Application\Handlers;

use App\Stock\Application\Contracts\StockRepositoryContract;
use App\Stock\Application\Contracts\Ports\ProductExistsContract;
use App\Stock\Application\DTO\InitStockDTO;
use App\Stock\Application\Exceptions\StockNotFound;
use App\Stock\Application\Results\StockData;
use App\Products\Application\Exceptions\ProductNotFound;

final class InitStockHandler
{
    public function __construct(
        private readonly StockRepositoryContract $stocks,
        private readonly ProductExistsContract $products,
    ) {}

    public function handle(InitStockDTO $dto): StockData
    {
        if (! $this->products->exists($dto->productId)) {
            throw new ProductNotFound();
        }

        $this->stocks->insertIfMissing($dto->productId);

        $stock = $this->stocks->getDataByProductId($dto->productId);

        if ($stock === null) {
            throw new StockNotFound($dto->productId);
        }

        return $stock;
    }
}
