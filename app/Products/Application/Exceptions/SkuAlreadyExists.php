<?php

declare(strict_types=1);

namespace App\Products\Application\Exceptions;

use App\Shared\Http\HttpError;

final class SkuAlreadyExists extends HttpError
{
    public function __construct(string $sku)
    {
        parent::__construct(
            errorCode: 'sku_already_taken',
            status: 422,
            meta: ['sku' => $sku],
            message: 'Product with this sku already exists.',
        );
    }
}
