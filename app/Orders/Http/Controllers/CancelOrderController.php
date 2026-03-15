<?php

declare(strict_types=1);

namespace App\Orders\Http\Controllers;

use App\Orders\Application\DTO\CancelOrderDTO;
use App\Orders\Application\Handlers\CancelOrderHandler;
use App\Orders\Http\Requests\CancelOrderRequest;
use App\Orders\Http\Resources\OrderResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class CancelOrderController
{
    public function __construct(
        private readonly CancelOrderHandler $handler,
    ) {}

    public function __invoke(string $publicUuid, CancelOrderRequest $request): JsonResource
    {
        $dto = CancelOrderDTO::fromArray($publicUuid, $request->validated());

        $order = $this->handler->handle($dto);

        return new OrderResource($order);
    }
}
