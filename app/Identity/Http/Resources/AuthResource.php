<?php

declare(strict_types=1);

namespace App\Identity\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AuthResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'token' => $this->resource->token,
            'user' => new UserResource($this->resource->user),
        ];
    }
}
