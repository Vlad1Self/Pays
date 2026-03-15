<?php

declare(strict_types=1);

namespace App\Orders\Application\Handlers;

use App\Orders\Application\Contracts\OrderItemRepositoryContract;
use App\Orders\Application\Contracts\OrderRepositoryContract;
use App\Orders\Application\Contracts\Ports\CreatePaymentToOrder;
use App\Orders\Application\Contracts\Ports\StockAdjustContract;
use App\Orders\Application\DTO\PlaceOrderDTO;
use App\Orders\Application\Exceptions\OrderHasNoItems;
use App\Orders\Application\Exceptions\OrderNotDraft;
use App\Orders\Application\Exceptions\OrderNotFound;
use App\Orders\Application\Results\OrderData;
use App\Orders\Domain\OrderStatus;
use Illuminate\Support\Facades\DB;

final class PlaceOrderHandler
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
        private readonly OrderItemRepositoryContract $items,
        private readonly StockAdjustContract $stock,
        private readonly CreatePaymentToOrder $payments,
    ) {}

    public function handle(PlaceOrderDTO $dto): OrderData
    {
        return DB::transaction(function () use ($dto): OrderData {

            $order = $this->orders->findModelByPublicUuidForUpdate($dto->publicUuid);

            if ($order === null) {
                throw new OrderNotFound($dto->publicUuid);
            }

            if ((string) $order->status !== OrderStatus::Draft->value) {
                throw new OrderNotDraft((int) $order->id, (string) $order->status);
            }

            $orderItems = $this->items->listForOrder((int) $order->id);
            usort($orderItems, static fn($a, $b) => $a->productId <=> $b->productId);

            if ($orderItems === []) {
                throw new OrderHasNoItems((int) $order->id);
            }

            $totalAmount = 0;
            foreach ($orderItems as $item) {
                $totalAmount += $item->price * $item->quantity;
                $this->stock->adjust($item->productId, -$item->quantity);
            }

            $order->total_amount = $totalAmount;
            $order->status = OrderStatus::Placed->value;
            $order->placed_at = now();

            $order = $this->orders->saveWithoutRefresh($order);

            $this->payments->create((string) $order->public_uuid);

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
