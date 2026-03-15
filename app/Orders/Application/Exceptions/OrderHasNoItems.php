<?php

declare(strict_types=1);

namespace App\Orders\Application\Exceptions;

use App\Shared\Http\HttpError;

final class OrderHasNoItems extends HttpError
{
    public function __construct(int $orderId)
    {
        parent::__construct(
            errorCode: 'order_has_no_items',
            status: 409,
            message: 'Order has no items.',
            meta: ['order_id' => $orderId],
        );
    }
}
