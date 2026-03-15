<?php

declare(strict_types=1);

namespace App\Payments\Infrastructure\Bridges;

use App\Orders\Application\Contracts\Ports\CreatePaymentToOrder;
use App\Payments\Application\DTO\CreatePaymentDTO;
use App\Payments\Application\Handlers\CreatePaymentHandler;

final class CreatePaymentToOrderBridge implements CreatePaymentToOrder
{
    public function __construct(
        private readonly CreatePaymentHandler $handler,
    ) {}

    public function create(string $publicUuid): void
    {
        $dto = CreatePaymentDTO::fromArray([
            'order_public_uuid' => $publicUuid,
            'provider' => null,
            'meta' => [
                'order_public_uuid' => $publicUuid,
            ],
        ]);

        $this->handler->handle($dto);
    }
}
