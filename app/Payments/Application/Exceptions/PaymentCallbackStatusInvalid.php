<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentCallbackStatusInvalid extends HttpError
{
    public function __construct(string $status)
    {
        parent::__construct(
            errorCode: 'payment_callback_status_invalid',
            status: 422,
            message: 'Payment callback status is invalid.',
            meta: ['status' => $status],
        );
    }
}
