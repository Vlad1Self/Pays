<?php

declare(strict_types=1);

namespace App\Stock\Http\Controllers;

use App\Stock\Application\DTO\InitStockDTO;
use App\Stock\Application\Handlers\InitStockHandler;
use App\Stock\Http\Requests\InitStockRequest;
use App\Stock\Http\Resources\StockResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class InitStockController
{
    public function __construct(
        private readonly InitStockHandler $handler,
    ) {}

    public function __invoke(int $productId): JsonResource
    {
        $stock = $this->handler->handle(new InitStockDTO(productId: $productId));

        return new StockResource($stock);
    }
}
