<?php

declare(strict_types=1);

namespace App\Orders\Http\Controllers;

use App\Orders\Application\DTO\AddOrderItemDTO;
use App\Orders\Application\Handlers\AddOrderItemHandler;
use App\Orders\Http\Requests\AddOrderItemRequest;
use App\Orders\Http\Resources\OrderResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class AddOrderItemController
{
    public function __construct(
        private readonly AddOrderItemHandler $handler,
    ) {}

    public function __invoke(string $publicUuid, AddOrderItemRequest $request): JsonResource
    {
        $dto = AddOrderItemDTO::fromArray($publicUuid, $request->validated());

        $order = $this->handler->handle($dto);

        return new OrderResource($order);
    }
}
