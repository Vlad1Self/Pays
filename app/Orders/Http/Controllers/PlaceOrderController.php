<?php

declare(strict_types=1);

namespace App\Orders\Http\Controllers;

use App\Orders\Application\DTO\PlaceOrderDTO;
use App\Orders\Application\Handlers\PlaceOrderHandler;
use App\Orders\Http\Requests\PlaceOrderRequest;
use App\Orders\Http\Resources\OrderResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class PlaceOrderController
{
    public function __construct(
        private readonly PlaceOrderHandler $handler,
    ) {}

    public function __invoke(string $publicUuid, PlaceOrderRequest $request): JsonResource
    {
        $dto = PlaceOrderDTO::fromPublicUuid($publicUuid);

        $order = $this->handler->handle($dto);

        return new OrderResource($order);
    }
}
