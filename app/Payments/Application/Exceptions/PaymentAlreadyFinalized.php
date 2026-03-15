<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentAlreadyFinalized extends HttpError
{
    public function __construct(string $publicUuid, string $status)
    {
        parent::__construct(
            errorCode: 'payment_already_finalized',
            status: 409,
            message: 'Payment already finalized.',
            meta: ['public_uuid' => $publicUuid, 'status' => $status],
        );
    }
}
