<?php

declare(strict_types=1);

namespace App\Products\Application\Handlers;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Application\DTO\UpdateProductDTO;
use App\Products\Application\Exceptions\ProductNotFound;
use App\Products\Application\Exceptions\SkuAlreadyExists;
use App\Products\Application\Results\ProductData;

final class UpdateProductHandler
{
    public function __construct(
        private readonly ProductRepositoryContract $products,
    ) {}

    public function handle(int $id, UpdateProductDTO $dto): ProductData
    {

        $product = $this->products->findModelById($id);

        if ($product === null) {
            throw new ProductNotFound();
        }

        $existing = $this->products->findModelBySku($dto->sku);
        if ($existing !== null && (int) $existing->id !== (int) $product->id) {
            throw new SkuAlreadyExists($dto->sku);
        }

        $product->sku = $dto->sku;
        $product->name = $dto->name;
        $product->amount = $dto->amount;

        $product = $this->products->save($product);

        return new ProductData(
            id: (int) $product->id,
            sku: (string) $product->sku,
            name: (string) $product->name,
            amount: (int) $product->amount,
        );
    }
}
