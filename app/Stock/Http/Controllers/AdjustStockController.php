<?php

declare(strict_types=1);

namespace App\Stock\Http\Controllers;

use App\Stock\Application\DTO\AdjustStockDTO;
use App\Stock\Application\Handlers\AdjustStockHandler;
use App\Stock\Http\Requests\AdjustStockRequest;
use App\Stock\Http\Resources\StockResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class AdjustStockController
{
    public function __construct(
        private readonly AdjustStockHandler $handler,
    ) {}

    public function __invoke(int $productId, AdjustStockRequest $request): JsonResource
    {
        $dto = AdjustStockDTO::fromArray($productId, $request->validated());

        $stock = $this->handler->handle($dto);

        return new StockResource($stock);
    }
}
