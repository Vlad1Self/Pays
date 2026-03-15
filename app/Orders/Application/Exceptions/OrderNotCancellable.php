<?php

declare(strict_types=1);

namespace App\Orders\Application\Exceptions;

use App\Shared\Http\HttpError;

final class OrderNotCancellable extends HttpError
{
    public function __construct(string $publicUuid, string $status)
    {
        parent::__construct(
            errorCode: 'order_not_cancellable',
            status: 409,
            message: 'Order is not cancellable.',
            meta: ['public_uuid' => $publicUuid, 'status' => $status],
        );
    }
}
