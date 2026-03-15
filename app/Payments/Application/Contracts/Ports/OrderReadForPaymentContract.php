<?php

declare(strict_types=1);

namespace App\Payments\Application\Contracts\Ports;

use App\Payments\Application\Results\OrderPaymentData;

interface OrderReadForPaymentContract
{
    public function getByPublicUuid(string $publicUuid): ?OrderPaymentData;
}
