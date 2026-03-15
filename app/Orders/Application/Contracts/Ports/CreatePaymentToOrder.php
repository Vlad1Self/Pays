<?php

declare(strict_types=1);

namespace App\Orders\Application\Contracts\Ports;

interface CreatePaymentToOrder
{
    public function create(string $publicUuid): void;
}
