<?php

declare(strict_types=1);

namespace App\Payments\Http\Controllers;

use App\Payments\Application\DTO\PayPaymentDTO;
use App\Payments\Application\Handlers\PayPaymentHandler;
use App\Payments\Http\Resources\PaymentResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class PayPaymentController
{
    public function __construct(
        private readonly PayPaymentHandler $handler,
    ) {}

    public function __invoke(string $publicUuid): JsonResource
    {
        $dto = PayPaymentDTO::fromPublicUuid($publicUuid);

        $payment = $this->handler->handle($dto);

        return new PaymentResource($payment);
    }
}
