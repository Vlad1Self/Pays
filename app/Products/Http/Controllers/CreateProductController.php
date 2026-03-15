<?php

declare(strict_types=1);

namespace App\Products\Http\Controllers;

use App\Products\Application\DTO\CreateProductDTO;
use App\Products\Application\Handlers\CreateProductHandler;
use App\Products\Http\Requests\CreateProductRequest;
use App\Products\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class CreateProductController
{
    public function __construct(
        private readonly CreateProductHandler $handler,
    ) {}

    public function __invoke(CreateProductRequest $request): JsonResource
    {
        $dto = CreateProductDTO::fromArray($request->validated());

        $product = $this->handler->handle($dto);

        return new ProductResource($product);
    }
}
