<?php

declare(strict_types=1);

namespace App\Orders\Application\Exceptions;

use App\Shared\Http\HttpError;

final class OrderNotDraft extends HttpError
{
    public function __construct(int $orderId, string $status)
    {
        parent::__construct(
            errorCode: 'order_not_draft',
            status: 409,
            message: 'Order is not in draft status.',
            meta: ['order_id' => $orderId, 'status' => $status],
        );
    }
}
