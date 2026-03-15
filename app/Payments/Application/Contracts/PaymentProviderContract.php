<?php

declare(strict_types=1);

namespace App\Payments\Application\Contracts;

interface PaymentProviderContract
{
    public function name(): string;

    public function pay(string $paymentUuid, int $amount, string $currency): string;
}
