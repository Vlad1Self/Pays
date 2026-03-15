<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentProviderNotSelected extends HttpError
{
    public function __construct(string $publicUuid)
    {
        parent::__construct(
            errorCode: 'payment_provider_not_selected',
            status: 409,
            message: 'Payment provider is not selected.',
            meta: ['public_uuid' => $publicUuid],
        );
    }
}
