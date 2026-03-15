<?php

namespace App\Products\Application\Contracts;

use App\Products\Application\Results\ListProductsData;
use App\Products\Application\Results\ProductData;
use App\Products\Models\Product;

interface ProductRepositoryContract
{

    public function findModelBySku(string $sku): ?Product;

    public function findModelById(int $id): ?Product;

    public function save(Product $product): Product;

    public function delete(Product $product): void;

    public function getDataById(int $id): ?ProductData;

    public function getDataBySku(string $sku): ?ProductData;

    public function getAll($limit = 10, $offset = 0): ?ListProductsData;
}
