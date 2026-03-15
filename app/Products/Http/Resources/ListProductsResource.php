<?php

declare(strict_types=1);

namespace App\Products\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ListProductsResource extends JsonResource
{

    public function toArray($request): array
    {
        $items = array_map(
            static fn ($item) => (new ProductResource($item))->toArray($request),
            $this->resource->items,
        );

        return [
            'items' => $items,
            'limit' => $this->resource->limit,
            'offset' => $this->resource->offset,
            'total' => $this->resource->total,
        ];
    }
}
