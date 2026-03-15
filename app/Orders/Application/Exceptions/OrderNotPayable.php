<?php

declare(strict_types=1);

namespace App\Orders\Application\Exceptions;

use App\Shared\Http\HttpError;

final class OrderNotPayable extends HttpError
{
    public function __construct(string $publicUuid, string $status)
    {
        parent::__construct(
            errorCode: 'order_not_payable',
            status: 409,
            message: 'Order is not payable.',
            meta: ['public_uuid' => $publicUuid, 'status' => $status],
        );
    }
}
