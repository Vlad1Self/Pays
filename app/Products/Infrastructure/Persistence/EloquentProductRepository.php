<?php

declare(strict_types=1);

namespace App\Products\Infrastructure\Persistence;

use App\Products\Application\Contracts\ProductRepositoryContract;
use App\Products\Application\Results\ListProductsData;
use App\Products\Application\Results\ProductData;
use App\Products\Models\Product;

final class EloquentProductRepository implements ProductRepositoryContract
{
    public function findModelBySku(string $sku): ?Product
    {
        return Product::query()
            ->where('sku', $sku)
            ->first();
    }

    public function findModelById(int $id): ?Product
    {
        return Product::query()
            ->whereKey($id)
            ->first();
    }

    public function save(Product $product): Product
    {
        $product->save();

        $product->refresh();

        return $product;
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    public function getDataById(int $id): ?ProductData
    {
        $row = Product::query()
            ->select(['id', 'sku', 'name', 'amount'])
            ->whereKey($id)
            ->first();

        if ($row === null) {
            return null;
        }

        return new ProductData(
            id: (int) $row->id,
            sku: (string) $row->sku,
            name: (string) $row->name,
            amount: (int) $row->amount,
        );
    }

    public function getDataBySku(string $sku): ?ProductData
    {
        $row = Product::query()
            ->select(['id', 'sku', 'name', 'amount'])
            ->where('sku', $sku)
            ->first();

        if ($row === null) {
            return null;
        }

        return new ProductData(
            id: (int) $row->id,
            sku: (string) $row->sku,
            name: (string) $row->name,
            amount: (int) $row->amount,
        );
    }

    public function getAll($limit = 10, $offset = 0): ?ListProductsData
    {
        $query = Product::query()
            ->select(['id', 'sku', 'name', 'amount'])
            ->orderBy('id');

        $total = (clone $query)->count();

        $rows = $query
            ->limit((int) $limit)
            ->offset((int) $offset)
            ->get();

        $items = [];

        foreach ($rows as $row) {
            $items[] = new ProductData(
                id: (int) $row->id,
                sku: (string) $row->sku,
                name: (string) $row->name,
                amount: (int) $row->amount,
            );
        }

        return new ListProductsData(
            items: $items,
            limit: (int) $limit,
            offset: (int) $offset,
            total: (int) $total,
        );
    }
}
