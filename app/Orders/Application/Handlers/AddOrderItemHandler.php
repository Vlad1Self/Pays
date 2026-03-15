<?php

declare(strict_types=1);

namespace App\Orders\Application\Handlers;

use App\Orders\Application\Contracts\OrderItemRepositoryContract;
use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Application\DTO\AddOrderItemDTO;
use App\Orders\Application\Exceptions\OrderNotDraft;
use App\Orders\Application\Exceptions\OrderNotFound;
use App\Orders\Application\Results\OrderData;
use App\Orders\Domain\OrderStatus;
use Illuminate\Support\Facades\DB;

final class AddOrderItemHandler
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
        private readonly OrderItemRepositoryContract $items,
    ) {}

    public function handle(AddOrderItemDTO $dto): OrderData
    {
        return DB::transaction(function () use ($dto): OrderData {

            $order = $this->orders->findModelByPublicUuidForUpdate($dto->publicUuid);

            if ($order === null) {
                throw new OrderNotFound($dto->publicUuid);
            }

            if ((string) $order->status !== OrderStatus::Draft->value) {
                throw new OrderNotDraft((int) $order->id, (string) $order->status);
            }

            $this->items->upsert(
                orderId: (int) $order->id,
                productId: $dto->productId,
                price: $dto->price,
                quantity: $dto->quantity,
            );

            $order->total_amount = $this->items->sumTotalForOrder((int) $order->id);

            $order = $this->orders->saveWithoutRefresh($order);

            return new OrderData(
                id: (int) $order->id,
                userId: $order->user_id !== null ? (int) $order->user_id : null,
                publicUuid: (string) $order->public_uuid,
                status: (string) $order->status,
                totalAmount: (int) $order->total_amount,
                currency: (string) ($order->currency ?? 'EUR'),
                placedAt: $order->placed_at?->format(DATE_ATOM),
                cancelledAt: $order->cancelled_at?->format(DATE_ATOM),
                cancelReason: $order->cancel_reason,
                items: [],
            );
        });
    }
}
