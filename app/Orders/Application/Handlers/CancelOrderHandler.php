<?php

declare(strict_types=1);

namespace App\Orders\Application\Handlers;

use App\Orders\Application\Contracts\OrderItemRepositoryContract;
use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Application\Contracts\Ports\StockAdjustContract;
use App\Orders\Application\DTO\CancelOrderDTO;
use App\Orders\Application\Exceptions\OrderNotCancellable;
use App\Orders\Application\Exceptions\OrderNotFound;
use App\Orders\Application\Results\OrderData;
use App\Orders\Domain\OrderStatus;
use Illuminate\Support\Facades\DB;

final class CancelOrderHandler
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
        private readonly OrderItemRepositoryContract $items,
        private readonly StockAdjustContract $stock,
    ) {}

    public function handle(CancelOrderDTO $dto): OrderData
    {
        return DB::transaction(function () use ($dto): OrderData {

            $order = $this->orders->findModelByPublicUuidForUpdate($dto->publicUuid);

            if ($order === null) {
                throw new OrderNotFound($dto->publicUuid);
            }

            if ((string) $order->status === OrderStatus::Cancelled->value) {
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
            }

            if (
                (string) $order->status !== OrderStatus::Draft->value
                && (string) $order->status !== OrderStatus::Placed->value
            ) {
                throw new OrderNotCancellable($dto->publicUuid, (string) $order->status);
            }

            if ((string) $order->status === OrderStatus::Placed->value) {

                $orderItems = $this->items->listForOrder((int) $order->id);
                usort($orderItems, static fn($a, $b) => $a->productId <=> $b->productId);

                foreach ($orderItems as $item) {
                    $this->stock->adjust($item->productId, $item->quantity);
                }
            }

            $order->status = OrderStatus::Cancelled->value;
            $order->cancelled_at = now();
            $order->cancel_reason = $dto->reason;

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
