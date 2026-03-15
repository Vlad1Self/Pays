<?php

declare(strict_types=1);

namespace App\Payments\Application\Handlers;

use App\Payments\Application\Contracts\Ports\OrderPaymentStatusContract;
use App\Payments\Application\Contracts\PaymentRepositoryContract;
use App\Payments\Application\DTO\ProviderCallbackDTO;
use App\Payments\Application\Exceptions\PaymentAlreadyFinalized;
use App\Payments\Application\Exceptions\PaymentCallbackStatusInvalid;
use App\Payments\Application\Exceptions\PaymentNotFound;
use App\Payments\Application\Exceptions\PaymentProviderMismatch;
use App\Payments\Application\Exceptions\PaymentProviderNotSelected;
use App\Payments\Application\Results\PaymentData;
use App\Payments\Domain\PaymentStatus;
use Illuminate\Support\Facades\DB;

final class HandleProviderCallbackHandler
{
    public function __construct(
        private readonly PaymentRepositoryContract $payments,
        private readonly OrderPaymentStatusContract $orders,
    ) {}

    public function handle(ProviderCallbackDTO $dto): PaymentData
    {

        $payment = $this->payments->findModelByPublicUuid($dto->publicUuid);

        if ($payment === null) {
            throw new PaymentNotFound($dto->publicUuid);
        }

        if ($payment->provider === null) {
            throw new PaymentProviderNotSelected($dto->publicUuid);
        }

        if ($dto->provider !== null && $dto->provider !== (string) $payment->provider) {
            throw new PaymentProviderMismatch($dto->publicUuid, $dto->provider);
        }

        $targetStatus = $this->mapStatus($dto->status);

        if ((string) $payment->status !== PaymentStatus::Pending->value) {
            if ((string) $payment->status === $targetStatus) {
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

            throw new PaymentAlreadyFinalized($dto->publicUuid, (string) $payment->status);
        }

        $payment = DB::transaction(function () use ($payment, $dto, $targetStatus): PaymentData {
            if ($targetStatus === PaymentStatus::Paid->value) {
                $payment->status = PaymentStatus::Paid->value;
                if ($dto->providerReference !== null) {
                    $payment->provider_reference = $dto->providerReference;
                }
                $payment = $this->payments->save($payment);
                $this->orders->markPaid((string) $payment->order_public_uuid);
            } else {
                $payment->status = PaymentStatus::Failed->value;
                if ($dto->providerReference !== null) {
                    $payment->provider_reference = $dto->providerReference;
                }
                $payment = $this->payments->save($payment);
            }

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
        });

        return $payment;
    }

    private function mapStatus(string $status): string
    {
        return match ($status) {
            'succeeded' => PaymentStatus::Paid->value,
            'failed' => PaymentStatus::Failed->value,
            default => throw new PaymentCallbackStatusInvalid($status),
        };
    }
}
