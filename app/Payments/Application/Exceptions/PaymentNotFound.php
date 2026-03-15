<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentNotFound extends HttpError
{
    public function __construct(string $publicUuid)
    {
        parent::__construct(
            errorCode: 'payment_not_found',
            status: 404,
            message: 'Payment not found.',
            meta: ['public_uuid' => $publicUuid],
        );
    }
}
