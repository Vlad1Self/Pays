<?php

declare(strict_types=1);

namespace App\Payments\Infrastructure\Providers;

use App\Payments\Application\Contracts\PaymentProviderContract;
use App\Payments\Application\Contracts\Ports\PaymentProviderRegistryContract;
use App\Payments\Application\Exceptions\PaymentProviderNotAllowed;

final class PaymentProviderFactory implements PaymentProviderRegistryContract
{
    public function __construct(
        private readonly FakePaymentProvider $fake,
        private readonly StripePaymentProvider $stripe,
    ) {}

    public function get(string $provider): PaymentProviderContract
    {
        return match ($provider) {
            'fake' => $this->fake,
            'stripe' => $this->stripe,
            default => throw new PaymentProviderNotAllowed($provider),
        };
    }
}
