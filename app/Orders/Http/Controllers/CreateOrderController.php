<?php

declare(strict_types=1);

namespace App\Orders\Http\Controllers;

use App\Orders\Application\DTO\CreateOrderDTO;
use App\Orders\Application\Handlers\CreateOrderHandler;
use App\Orders\Http\Requests\CreateOrderRequest;
use App\Orders\Http\Resources\OrderResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class CreateOrderController
{
    public function __construct(
        private readonly CreateOrderHandler $handler,
    ) {}

    public function __invoke(CreateOrderRequest $request): JsonResource
    {
        $dto = CreateOrderDTO::fromArray([
            'user_id' => $request->user()?->id,
        ]);

        $order = $this->handler->handle($dto);

        return new OrderResource($order);
    }
}
