<?php

declare(strict_types=1);

namespace App\Stock\Http\Controllers;

use App\Stock\Application\Handlers\GetStockHandler;
use App\Stock\Http\Resources\StockResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class GetStockController
{
    public function __construct(
        private readonly GetStockHandler $handler,
    ) {}

    public function __invoke(int $productId): JsonResource
    {
        $stock = $this->handler->handle($productId);

        return new StockResource($stock);
    }
}
