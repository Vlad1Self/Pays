<?php

declare(strict_types=1);

namespace App\Payments\Infrastructure\Persistence;

use App\Payments\Application\Contracts\PaymentRepositoryContract;
use App\Payments\Models\Payment;

final class EloquentPaymentRepository implements PaymentRepositoryContract
{
    public function findModelByPublicUuid(string $publicUuid): ?Payment
    {
        return Payment::query()
            ->where('public_uuid', $publicUuid)
            ->first();
    }

    public function save(Payment $payment): Payment
    {
        $payment->save();
        $payment->refresh();

        return $payment;
    }
}
