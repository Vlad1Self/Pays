<?php

declare(strict_types=1);

namespace App\Products\Application\Exceptions;

use App\Shared\Http\HttpError;

final class ProductNotFound extends HttpError
{
    public function __construct()
    {
        parent::__construct(
            errorCode: 'product_not_found',
            status: 404,
            message: 'Product not found.',
            meta: [],
        );
    }
}
