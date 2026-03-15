<?php

declare(strict_types=1);

namespace App\Products\Application\Handlers;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Application\Exceptions\ProductNotFound;
use App\Products\Application\Results\ProductData;

final class GetProductHandler
{
    public function __construct(
        private readonly ProductRepositoryContract $products,
    ) {}

    public function handle(int $id): ProductData
    {
        $product = $this->products->getDataById($id);

        if ($product === null) {
            throw new ProductNotFound();
        }

        return $product;
    }
}
