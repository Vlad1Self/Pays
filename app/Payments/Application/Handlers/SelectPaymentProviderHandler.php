<?php

declare(strict_types=1);

namespace App\Payments\Application\Handlers;

use App\Payments\Application\Contracts\PaymentRepositoryContract;
use App\Payments\Application\DTO\SelectPaymentProviderDTO;
use App\Payments\Application\Exceptions\PaymentNotFound;
use App\Payments\Application\Exceptions\PaymentProviderNotAllowed;
use App\Payments\Application\Exceptions\PaymentProviderNotSelectable;
use App\Payments\Application\Results\PaymentData;
use App\Payments\Domain\PaymentProvider;
use App\Payments\Domain\PaymentStatus;

final class SelectPaymentProviderHandler
{
    public function __construct(
        private readonly PaymentRepositoryContract $payments,
    ) {}

    public function handle(SelectPaymentProviderDTO $dto): PaymentData
    {
        if (!PaymentProvider::isAllowed($dto->provider)) {
            throw new PaymentProviderNotAllowed($dto->provider);
        }

        $payment = $this->payments->findModelByPublicUuid($dto->publicUuid);

        if ($payment === null) {
            throw new PaymentNotFound($dto->publicUuid);
        }

        if (
            (string) $payment->status !== PaymentStatus::Pending->value
            || $payment->provider_reference !== null
        ) {
            throw new PaymentProviderNotSelectable($dto->publicUuid, (string) $payment->status);
        }

        $payment->provider = $dto->provider;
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
