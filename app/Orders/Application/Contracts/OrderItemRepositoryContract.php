<?php

declare(strict_types=1);

namespace App\Orders\Application\Contracts;

interface OrderItemRepositoryContract
{
    public function upsert(int $orderId, int $productId, int $price, int $quantity): void;

    public function sumTotalForOrder(int $orderId): int;

    public function listForOrder(int $orderId): array;
}
