<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure\Bridges;

use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Domain\OrderStatus;
use App\Orders\Application\Exceptions\OrderNotPayable;
use App\Orders\Application\Exceptions\OrderNotFound;
use App\Payments\Application\Contracts\Ports\OrderPaymentStatusContract;

final class OrderPaymentStatusBridge implements OrderPaymentStatusContract
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
    ) {}

    public function markPaid(string $publicUuid): void
    {
        $order = $this->orders->findModelByPublicUuidForUpdate($publicUuid);

        if ($order === null) {
            throw new OrderNotFound($publicUuid);
        }

        if ((string) $order->status === OrderStatus::Paid->value) {
            return;
        }

        if ((string) $order->status !== OrderStatus::Placed->value) {
            throw new OrderNotPayable($publicUuid, (string) $order->status);
        }

        $order->status = OrderStatus::Paid->value;
        $this->orders->saveWithoutRefresh($order);
    }
}
