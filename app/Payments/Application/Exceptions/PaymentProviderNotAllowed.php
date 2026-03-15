<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentProviderNotAllowed extends HttpError
{
    public function __construct(string $provider)
    {
        parent::__construct(
            errorCode: 'payment_provider_not_allowed',
            status: 422,
            message: 'Payment provider is not allowed.',
            meta: ['provider' => $provider],
        );
    }
}
