<?php

declare(strict_types=1);

namespace App\Stock\Application\Contracts\Ports;

interface ProductExistsContract
{
    public function exists(int $productId): bool;
}
