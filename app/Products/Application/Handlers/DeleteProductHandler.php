<?php

declare(strict_types=1);

namespace App\Products\Application\Handlers;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Application\Exceptions\ProductNotFound;

final class DeleteProductHandler
{
    public function __construct(
        private readonly ProductRepositoryContract $products,
    ) {}

    public function handle(int $id): void
    {
        $product = $this->products->findModelById($id);

        if ($product === null) {
            throw new ProductNotFound();
        }

        $this->products->delete($product);
    }
}
