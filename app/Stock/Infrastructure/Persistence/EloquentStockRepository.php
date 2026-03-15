<?php

declare(strict_types=1);

namespace App\Stock\Infrastructure\Persistence;

use App\Stock\Application\Contracts\StockRepositoryContract;
use App\Stock\Application\Results\StockData;
use App\Stock\Models\Stock;
use Illuminate\Support\Facades\DB;
use App\Stock\Application\Exceptions\InsufficientStock;

final class EloquentStockRepository implements StockRepositoryContract
{
    public function getDataByProductId(int $productId): ?StockData
    {
        $row = Stock::query()
            ->select(['id', 'product_id', 'quantity', 'version'])
            ->where('product_id', $productId)
            ->first();

        if ($row === null) {
            return null;
        }

        return new StockData(
            id: (int) $row->id,
            productId: (int) $row->product_id,
            quantity: (int) $row->quantity,
            version: (int) $row->version,
        );
    }

    public function findModelByProductId(int $productId): ?Stock
    {
        return Stock::query()
            ->where('product_id', $productId)
            ->first();
    }

    public function insertIfMissing(int $productId): void
    {
        Stock::query()->insertOrIgnore([
            'product_id' => $productId,
            'quantity' => 0,
            'version' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function save(Stock $stock): Stock
    {
        $stock->save();

        $stock->refresh();

        return $stock;
    }

    public function adjustReturningData(
        int $productId,
        int $delta,
        int $expectedVersion,
        bool $disallowNegative = true,
    ): ?StockData {
        $sql = <<<SQL
UPDATE stocks
SET
    quantity = quantity + :delta,
    version = version + 1,
    updated_at = NOW()
WHERE
    product_id = :product_id
    AND version = :expected_version
SQL;

        if ($disallowNegative) {

            $sql .= "\n    AND (quantity + :delta) >= 0";
        }

        $sql .= "\nRETURNING id, product_id, quantity, version;";

        $bindings = [
            'delta' => $delta,
            'product_id' => $productId,
            'expected_version' => $expectedVersion,
        ];

        $row = DB::selectOne($sql, $bindings);

        if ($row !== null) {
            return new StockData(
                id: (int) $row->id,
                productId: (int) $row->product_id,
                quantity: (int) $row->quantity,
                version: (int) $row->version,
            );
        }

        if ($disallowNegative && $delta < 0) {
            $currentQty = DB::table('stocks')
                ->where('product_id', $productId)
                ->value('quantity');

            if ($currentQty !== null && ((int) $currentQty) + $delta < 0) {
                throw new InsufficientStock($productId, $delta);
            }
        }

        return null;
    }
}
