<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure\Bridges;

use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Payments\Application\Contracts\Ports\OrderReadForPaymentContract;
use App\Payments\Application\Results\OrderPaymentData;

final class OrderReadForPaymentBridge implements OrderReadForPaymentContract
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
    ) {}

    public function getByPublicUuid(string $publicUuid): ?OrderPaymentData
    {
        $order = $this->orders->findModelByPublicUuid($publicUuid);

        if ($order === null) {
            return null;
        }

        $currency = (string) ($order->currency ?? 'EUR');

        return new OrderPaymentData(
            publicUuid: (string) $order->public_uuid,
            amount: (int) $order->total_amount,
            currency: $currency,
        );
    }
}
