<?php

declare(strict_types=1);

namespace App\Stock\Application\Exceptions;

use App\Shared\Http\HttpError;

final class StockNotFound extends HttpError
{
    public function __construct(int $productId)
    {
        parent::__construct(
            errorCode: 'stock_not_found',
            status: 404,
            message: 'Stock not found.',
            meta: ['product_id' => $productId],
        );
    }
}
