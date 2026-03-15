<?php

declare(strict_types=1);

namespace App\Payments\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

final class PaymentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'uuid' => $this->resource->publicUuid,
            'amount' => $this->resource->amount,
            'currency' => $this->resource->currency,
            'status' => $this->resource->status,
            'provider' => $this->resource->provider,
            'provider_reference' => $this->resource->providerReference,
            'order_public_uuid' => $this->resource->orderPublicUuid,
        ];
    }
}
