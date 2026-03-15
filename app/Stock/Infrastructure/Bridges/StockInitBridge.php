<?php

declare(strict_types=1);

namespace App\Stock\Infrastructure\Bridges;

use App\Products\Application\Contracts\Ports\StockInitContract;
use App\Stock\Application\DTO\InitStockDTO;
use App\Stock\Application\Handlers\InitStockHandler;

final class StockInitBridge implements StockInitContract
{
    public function __construct(
        private readonly InitStockHandler $handler,
    ) {}

    public function initForProduct(int $productId): void
    {
        $this->handler->handle(new InitStockDTO(productId: $productId));
    }
}
