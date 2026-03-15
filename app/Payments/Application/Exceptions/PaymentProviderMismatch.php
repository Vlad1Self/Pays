<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentProviderMismatch extends HttpError
{
    public function __construct(string $publicUuid, string $provider)
    {
        parent::__construct(
            errorCode: 'payment_provider_mismatch',
            status: 409,
            message: 'Payment provider mismatch.',
            meta: ['public_uuid' => $publicUuid, 'provider' => $provider],
        );
    }
}
