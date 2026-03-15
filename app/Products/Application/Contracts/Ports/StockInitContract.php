<?php

declare(strict_types=1);

namespace App\Products\Application\Contracts\Ports;

interface StockInitContract
{
    public function initForProduct(int $productId): void;
}
