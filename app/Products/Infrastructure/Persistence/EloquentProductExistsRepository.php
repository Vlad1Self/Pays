<?php

declare(strict_types=1);

namespace App\Products\Infrastructure\Persistence;

use App\Products\Models\Product;
use App\Stock\Application\Contracts\Ports\ProductExistsContract;

final class EloquentProductExistsRepository implements ProductExistsContract
{
    public function exists(int $productId): bool
    {
        return Product::query()
            ->whereKey($productId)
            ->exists();
    }
}
