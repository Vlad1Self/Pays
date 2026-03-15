<?php

declare(strict_types=1);

namespace App\Orders\Application\Contracts\Ports;

interface StockAdjustContract
{
    public function adjust(int $productId, int $delta): void;
}
