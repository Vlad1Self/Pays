<?php

declare(strict_types=1);

namespace App\Payments\Application\Contracts\Ports;

interface OrderPaymentStatusContract
{
    public function markPaid(string $publicUuid): void;
}
