<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure\Persistence;

use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Models\Order;

final class EloquentOrderRepository implements OrderRepositoryContract
{
    public function findModelById(int $id): ?Order
    {
        return Order::query()
            ->whereKey($id)
            ->first();
    }

    public function findModelByIdWithItems(int $id): ?Order
    {
        return Order::query()
            ->with('items')
            ->whereKey($id)
            ->first();
    }

    public function findModelByIdForUpdate(int $id): ?Order
    {
        return Order::query()
            ->whereKey($id)
            ->lockForUpdate()
            ->first();
    }

    public function findModelByPublicUuid(string $publicUuid): ?Order
    {
        return Order::query()
            ->where('public_uuid', $publicUuid)
            ->first();
    }

    public function findModelByPublicUuidForUpdate(string $publicUuid): ?Order
    {
        return Order::query()
            ->where('public_uuid', $publicUuid)
            ->lockForUpdate()
            ->first();
    }

    public function save(Order $order): Order
    {
        $order->save();
        $order->refresh();

        return $order;
    }

    public function saveWithoutRefresh(Order $order): Order
    {
        $order->save();

        return $order;
    }
}
