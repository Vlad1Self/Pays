<?php

declare(strict_types=1);

namespace App\Payments\Application\Handlers;

use App\Payments\Application\Contracts\Ports\PaymentProviderRegistryContract;
use App\Payments\Application\Contracts\PaymentRepositoryContract;
use App\Payments\Application\DTO\PayPaymentDTO;
use App\Payments\Application\Exceptions\PaymentNotFound;
use App\Payments\Application\Exceptions\PaymentNotPayable;
use App\Payments\Application\Exceptions\PaymentProviderNotSelected;
use App\Payments\Application\Results\PaymentData;
use App\Payments\Application\Contracts\Ports\OrderPaymentStatusContract;
use App\Payments\Domain\PaymentStatus;
use App\Payments\Models\Payment;
use Illuminate\Support\Facades\DB;

final class PayPaymentHandler
{
    public function __construct(
        private readonly PaymentRepositoryContract $payments,
        private readonly PaymentProviderRegistryContract $providers,
        private readonly OrderPaymentStatusContract $orders,
    ) {}

    public function handle(PayPaymentDTO $dto): PaymentData
    {
        $payment = $this->payments->findModelByPublicUuid($dto->publicUuid);

        if ($payment === null) {
            throw new PaymentNotFound($dto->publicUuid);
        }

        if ((string) $payment->status === PaymentStatus::Paid->value) {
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

        if ((string) $payment->status !== PaymentStatus::Pending->value) {
            throw new PaymentNotPayable($dto->publicUuid, (string) $payment->status);
        }

        if ($payment->provider === null) {
            throw new PaymentProviderNotSelected($dto->publicUuid);
        }

        $provider = $this->providers->get((string) $payment->provider);
        $reference = $provider->pay(
            (string) $payment->public_uuid,
            (int) $payment->amount,
            (string) $payment->currency
        );

        $payment = DB::transaction(function () use ($payment, $reference): Payment {
            $payment->provider_reference = $reference;
            $payment->status = PaymentStatus::Paid->value;
            $payment = $this->payments->save($payment);

            $this->orders->markPaid((string) $payment->order_public_uuid);

            return $payment;
        });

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
