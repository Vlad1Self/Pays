<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentProviderNotSelectable extends HttpError
{
    public function __construct(string $publicUuid, string $status)
    {
        parent::__construct(
            errorCode: 'payment_provider_not_selectable',
            status: 409,
            message: 'Payment provider cannot be selected.',
            meta: ['public_uuid' => $publicUuid, 'status' => $status],
        );
    }
}
