<?php

declare(strict_types=1);

namespace App\Stock\Application\Handlers;

use App\Stock\Application\Contracts\StockRepositoryContract;
use App\Stock\Application\DTO\AdjustStockDTO;
use App\Stock\Application\Exceptions\StockNotFound;
use App\Stock\Application\Exceptions\StockVersionConflict;
use App\Stock\Application\Results\StockData;

final class AdjustStockHandler
{

    private const MAX_RETRIES = 3;

    public function __construct(
        private readonly StockRepositoryContract $stocks,
    ) {}

    public function handle(AdjustStockDTO $dto): StockData
    {

        if ($dto->delta === 0) {
            $current = $this->stocks->getDataByProductId($dto->productId);
            if ($current === null) {
                throw new StockNotFound($dto->productId);
            }
            return $current;
        }

        for ($attempt = 1; $attempt <= self::MAX_RETRIES; $attempt++) {

            $current = $this->stocks->getDataByProductId($dto->productId);

            if ($current === null) {
                throw new StockNotFound($dto->productId);
            }

            $updated = $this->stocks->adjustReturningData(
                productId: $dto->productId,
                delta: $dto->delta,
                expectedVersion: $current->version,
                disallowNegative: true,
            );

            if ($updated !== null) {
                return $updated;
            }

        }

        throw new StockVersionConflict($dto->productId);
    }
}
