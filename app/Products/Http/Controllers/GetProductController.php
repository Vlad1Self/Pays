<?php

declare(strict_types=1);

namespace App\Products\Http\Controllers;

use App\Products\Application\Handlers\GetProductHandler;
use App\Products\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class GetProductController
{
    public function __construct(
        private readonly GetProductHandler $handler,
    ) {}

    public function __invoke(int $id): JsonResource
    {
        $product = $this->handler->handle($id);

        return new ProductResource($product);
    }
}
