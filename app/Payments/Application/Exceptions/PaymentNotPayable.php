<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentNotPayable extends HttpError
{
    public function __construct(string $publicUuid, string $status)
    {
        parent::__construct(
            errorCode: 'payment_not_payable',
            status: 409,
            message: 'Payment is not payable.',
            meta: ['public_uuid' => $publicUuid, 'status' => $status],
        );
    }
}
