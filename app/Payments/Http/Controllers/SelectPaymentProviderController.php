<?php

declare(strict_types=1);

namespace App\Payments\Http\Controllers;

use App\Payments\Application\DTO\SelectPaymentProviderDTO;
use App\Payments\Application\Handlers\SelectPaymentProviderHandler;
use App\Payments\Http\Requests\SelectPaymentProviderRequest;
use App\Payments\Http\Resources\PaymentResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class SelectPaymentProviderController
{
    public function __construct(
        private readonly SelectPaymentProviderHandler $handler,
    ) {}

    public function __invoke(string $publicUuid, SelectPaymentProviderRequest $request): JsonResource
    {
        $dto = SelectPaymentProviderDTO::fromArray($publicUuid, $request->validated());

        $payment = $this->handler->handle($dto);

        return new PaymentResource($payment);
    }
}
