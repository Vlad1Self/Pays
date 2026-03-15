<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure\Persistence;

use App\Orders\Application\Contracts\OrderItemRepositoryContract;
use App\Orders\Application\Results\OrderItemData;
use Illuminate\Support\Facades\DB;

final class EloquentOrderItemRepository implements OrderItemRepositoryContract
{

    public function upsert(int $orderId, int $productId, int $price, int $quantity): void
    {
        DB::statement(
            'INSERT INTO order_items (order_id, product_id, price, quantity, created_at, updated_at)
             VALUES (?, ?, ?, ?, NOW(), NOW())
             ON CONFLICT (order_id, product_id)
             DO UPDATE SET
                price = EXCLUDED.price,
                quantity = order_items.quantity + EXCLUDED.quantity,
                updated_at = NOW()',
            [$orderId, $productId, $price, $quantity]
        );
    }

    public function sumTotalForOrder(int $orderId): int
    {
        $total = DB::table('order_items')
            ->where('order_id', $orderId)
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as total')
            ->value('total');

        return (int) $total;
    }

    public function listForOrder(int $orderId): array
    {
        $rows = DB::table('order_items')
            ->where('order_id', $orderId)
            ->orderBy('id')
            ->get();

        $items = [];

        foreach ($rows as $row) {
            $items[] = new OrderItemData(
                id: (int) $row->id,
                productId: (int) $row->product_id,
                price: (int) $row->price,
                quantity: (int) $row->quantity,
            );
        }

        return $items;
    }

}
