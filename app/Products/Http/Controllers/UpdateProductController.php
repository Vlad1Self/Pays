<?php

declare(strict_types=1);

namespace App\Products\Http\Controllers;

use App\Products\Application\DTO\UpdateProductDTO;
use App\Products\Application\Handlers\UpdateProductHandler;
use App\Products\Http\Requests\UpdateProductRequest;
use App\Products\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class UpdateProductController
{
    public function __construct(
        private readonly UpdateProductHandler $handler,
    ) {}

    public function __invoke(int $id, UpdateProductRequest $request): JsonResource
    {
        $dto = UpdateProductDTO::fromArray($request->validated());

        $product = $this->handler->handle($id, $dto);

        return new ProductResource($product);
    }
}
