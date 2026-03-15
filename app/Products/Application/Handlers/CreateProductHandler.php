<?php

declare(strict_types=1);

namespace App\Products\Application\Handlers;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Application\Contracts\Ports\StockInitContract;
use App\Products\Application\DTO\CreateProductDTO;
use App\Products\Application\Exceptions\SkuAlreadyExists;
use App\Products\Application\Results\ProductData;
use App\Products\Models\Product;
use Illuminate\Support\Facades\DB;

final class CreateProductHandler
{
    public function __construct(
        private readonly ProductRepositoryContract $products,
        private readonly StockInitContract $stockInit,
    ) {}

    public function handle(CreateProductDTO $dto): ProductData
    {

        if ($this->products->findModelBySku($dto->sku) !== null) {
            throw new SkuAlreadyExists($dto->sku);
        }

        return DB::transaction(function () use ($dto): ProductData {

            $product = new Product();
            $product->sku = $dto->sku;
            $product->name = $dto->name;
            $product->amount = $dto->amount;

            $product = $this->products->save($product);

            $this->stockInit->initForProduct((int) $product->id);

            return new ProductData(
                id: (int) $product->id,
                sku: (string) $product->sku,
                name: (string) $product->name,
                amount: (int) $product->amount,
            );
        });
    }
}
