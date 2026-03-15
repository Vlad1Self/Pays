<?php

declare(strict_types=1);

namespace App\Stock\Infrastructure\Bridges;

use App\Orders\Application\Contracts\Ports\StockAdjustContract;
use App\Stock\Application\DTO\AdjustStockDTO;
use App\Stock\Application\Handlers\AdjustStockHandler;

final class StockAdjustBridge implements StockAdjustContract
{
    public function __construct(
        private readonly AdjustStockHandler $handler,
    ) {}

    public function adjust(int $productId, int $delta): void
    {
        $dto = new AdjustStockDTO(
            productId: $productId,
            delta: $delta,
        );

        $this->handler->handle($dto);
    }
}
