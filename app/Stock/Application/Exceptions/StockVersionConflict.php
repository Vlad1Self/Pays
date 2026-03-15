<?php

declare(strict_types=1);

namespace App\Stock\Application\Exceptions;

use App\Shared\Http\HttpError;

final class StockVersionConflict extends HttpError
{
    public function __construct(int $productId)
    {
        parent::__construct(
            errorCode: 'stock_version_conflict',
            status: 409,
            message: 'Stock version conflict.',
            meta: ['product_id' => $productId],
        );
    }
}
