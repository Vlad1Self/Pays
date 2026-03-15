<?php

declare(strict_types=1);

namespace App\Stock\Application\Exceptions;

use App\Shared\Http\HttpError;

final class InsufficientStock extends HttpError
{
    public function __construct(int $productId, int $delta)
    {
        parent::__construct(
            errorCode: 'insufficient_stock',
            status: 409,
            message: 'Insufficient stock.',
            meta: ['product_id' => $productId, 'delta' => $delta],
        );
    }
}
