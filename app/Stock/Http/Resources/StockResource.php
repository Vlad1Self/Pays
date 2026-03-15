<?php

declare(strict_types=1);

namespace App\Stock\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StockResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'product_id' => $this->resource->productId,
            'quantity' => $this->resource->quantity,
            'version' => $this->resource->version,
        ];
    }
}
