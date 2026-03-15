<?php

declare(strict_types=1);

namespace App\Stock\Application\Contracts;

use App\Stock\Application\Results\StockData;
use App\Stock\Models\Stock;

interface StockRepositoryContract
{

    public function getDataByProductId(int $productId): ?StockData;

    public function findModelByProductId(int $productId): ?Stock;

    public function insertIfMissing(int $productId): void;

    public function save(Stock $stock): Stock;

    public function adjustReturningData(
        int $productId,
        int $delta,
        int $expectedVersion,
        bool $disallowNegative = true,
    ): ?StockData;
}
