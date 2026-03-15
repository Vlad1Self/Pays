<?php

declare(strict_types=1);

namespace App\Orders\Application\Handlers;

use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Application\DTO\CreateOrderDTO;
use App\Orders\Application\Results\OrderData;
use App\Orders\Domain\OrderStatus;
use App\Orders\Models\Order;
use Illuminate\Support\Str;

final class CreateOrderHandler
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
    ) {}

    public function handle(CreateOrderDTO $dto): OrderData
    {

        $order = new Order();
        $order->user_id = $dto->userId;
        $order->public_uuid = (string) Str::uuid();
        $order->status = OrderStatus::Draft->value;
        $order->total_amount = 0;
        $order->currency = 'EUR';
        $order->placed_at = null;

        $order = $this->orders->save($order);

        return new OrderData(
            id: (int) $order->id,
            userId: $order->user_id !== null ? (int) $order->user_id : null,
            publicUuid: (string) $order->public_uuid,
            status: (string) $order->status,
            totalAmount: (int) $order->total_amount,
            currency: (string) $order->currency,
            placedAt: $order->placed_at?->format(DATE_ATOM),
            cancelledAt: $order->cancelled_at?->format(DATE_ATOM),
            cancelReason: $order->cancel_reason,
            items: [],
        );
    }
}
