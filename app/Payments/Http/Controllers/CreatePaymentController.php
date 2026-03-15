<?php

declare(strict_types=1);

namespace App\Payments\Http\Controllers;

use App\Payments\Application\DTO\CreatePaymentDTO;
use App\Payments\Application\Handlers\CreatePaymentHandler;
use App\Payments\Http\Requests\CreatePaymentRequest;
use App\Payments\Http\Resources\PaymentResource;
use Illuminate\Http\JsonResponse;

final class CreatePaymentController
{
    public function __construct(
        private readonly CreatePaymentHandler $handler,
    ) {}

    public function __invoke(CreatePaymentRequest $request): JsonResponse
    {
        $dto = CreatePaymentDTO::fromArray($request->validated());

        $payment = $this->handler->handle($dto);

        return (new PaymentResource($payment))
            ->response()
            ->setStatusCode(201);
    }
}
