<?php

declare(strict_types=1);

namespace App\Orders\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class OrderResource extends JsonResource
{

    public function toArray($request): array
    {
        $items = [];

        foreach ($this->resource->items as $item) {
            $items[] = [
                'id' => $item->id,
                'product_id' => $item->productId,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ];
        }

        return [
            'id' => $this->resource->id,
            'user_id' => $this->resource->userId,
            'public_uuid' => $this->resource->publicUuid,
            'status' => $this->resource->status,
            'total_amount' => $this->resource->totalAmount,
            'currency' => $this->resource->currency,
            'placed_at' => $this->resource->placedAt,
            'cancelled_at' => $this->resource->cancelledAt,
            'cancel_reason' => $this->resource->cancelReason,
            'items' => $items,
        ];
    }
}
