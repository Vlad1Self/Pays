<?php

declare(strict_types=1);

namespace App\Payments\Application\Contracts;

use App\Payments\Models\Payment;

interface PaymentRepositoryContract
{
    public function findModelByPublicUuid(string $publicUuid): ?Payment;

    public function save(Payment $payment): Payment;
}
