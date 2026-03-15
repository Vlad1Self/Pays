<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class OrderPaymentNotFound extends HttpError
{
    public function __construct(string $publicUuid)
    {
        parent::__construct(
            errorCode: 'order_not_found',
            status: 404,
            message: 'Order not found.',
            meta: ['public_uuid' => $publicUuid],
        );
    }
}
