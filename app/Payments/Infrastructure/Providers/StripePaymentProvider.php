<?php

declare(strict_types=1);

namespace App\Payments\Infrastructure\Providers;

use App\Payments\Application\Contracts\PaymentProviderContract;

final class StripePaymentProvider implements PaymentProviderContract
{
    public function name(): string
    {
        return 'stripe';
    }

    public function pay(string $paymentUuid, int $amount, string $currency): string
    {
        return 'stripe-' . $paymentUuid;
    }
}
