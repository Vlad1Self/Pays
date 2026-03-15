<?php

declare(strict_types=1);

namespace App\Payments\Http\Controllers;

use App\Payments\Application\DTO\ProviderCallbackDTO;
use App\Payments\Application\Handlers\HandleProviderCallbackHandler;
use App\Payments\Http\Requests\ProviderCallbackRequest;
use App\Payments\Http\Resources\PaymentResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProviderCallbackController
{
    public function __construct(
        private readonly HandleProviderCallbackHandler $handler,
    ) {}

    public function __invoke(string $publicUuid, ProviderCallbackRequest $request): JsonResource
    {
        $dto = ProviderCallbackDTO::fromArray($publicUuid, $request->validated());

        $payment = $this->handler->handle($dto);

        return new PaymentResource($payment);
    }
}
