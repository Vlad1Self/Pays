<?php

declare(strict_types=1);

namespace App\Orders\Application\Contracts;

use App\Orders\Models\Order;

interface OrderRepositoryContract
{
    public function findModelById(int $id): ?Order;

    public function findModelByIdWithItems(int $id): ?Order;

    public function findModelByIdForUpdate(int $id): ?Order;

    public function findModelByPublicUuid(string $publicUuid): ?Order;

    public function findModelByPublicUuidForUpdate(string $publicUuid): ?Order;

    public function save(Order $order): Order;

    public function saveWithoutRefresh(Order $order): Order;
}
