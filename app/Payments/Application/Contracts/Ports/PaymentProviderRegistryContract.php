<?php

declare(strict_types=1);

namespace App\Payments\Application\Contracts\Ports;

use App\Payments\Application\Contracts\PaymentProviderContract;

interface PaymentProviderRegistryContract
{
    public function get(string $provider): PaymentProviderContract;
}
