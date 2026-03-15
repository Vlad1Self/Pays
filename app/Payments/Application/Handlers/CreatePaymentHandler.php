<?php

declare(strict_types=1);

namespace App\Payments\Application\Handlers;

use App\Payments\Application\Contracts\Ports\OrderReadForPaymentContract;
use App\Payments\Application\Contracts\PaymentRepositoryContract;
use App\Payments\Application\DTO\CreatePaymentDTO;
use App\Payments\Application\Exceptions\OrderPaymentNotFound;
use App\Payments\Application\Exceptions\PaymentValidationFailed;
use App\Payments\Application\Results\PaymentData;
use App\Payments\Domain\PaymentCurrency;
use App\Payments\Domain\PaymentStatus;
use App\Payments\Models\Payment;
use Illuminate\Support\Str;

final class CreatePaymentHandler
{
    public function __construct(
        private readonly PaymentRepositoryContract $payments,
        private readonly OrderReadForPaymentContract $orders,
    ) {}

    public function handle(CreatePaymentDTO $dto): PaymentData
    {
        $order = $this->orders->getByPublicUuid($dto->orderPublicUuid);

        if ($order === null) {
            throw new OrderPaymentNotFound($dto->orderPublicUuid);
        }

        $errors = [];

        if ($order->amount <= 0) {
            $errors['amount'] = ['Amount must be greater than 0.'];
        }

        if (! PaymentCurrency::isAllowed($order->currency)) {
            $errors['currency'] = ['Currency is not supported.'];
        }

        if ($errors !== []) {
            throw new PaymentValidationFailed($errors);
        }

        $payment = new Payment();
        $payment->public_uuid = (string) Str::uuid();
        $payment->order_public_uuid = $dto->orderPublicUuid;
        $payment->amount = $order->amount;
        $payment->currency = $order->currency;
        $payment->status = PaymentStatus::Pending->value;
        $payment->provider = $dto->provider;
        $payment->provider_reference = null;
        $payment->meta = $dto->meta;

        $payment = $this->payments->save($payment);

        return new PaymentData(
            id: (int) $payment->id,
            publicUuid: (string) $payment->public_uuid,
            amount: (int) $payment->amount,
            currency: (string) $payment->currency,
            status: (string) $payment->status,
            provider: $payment->provider !== null ? (string) $payment->provider : null,
            providerReference: $payment->provider_reference !== null ? (string) $payment->provider_reference : null,
            orderPublicUuid: (string) $payment->order_public_uuid,
        );
    }
}
