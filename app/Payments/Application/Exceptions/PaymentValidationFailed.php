<?php

declare(strict_types=1);

namespace App\Payments\Application\Exceptions;

use App\Shared\Http\HttpError;

final class PaymentValidationFailed extends HttpError
{
    public function __construct(array $fields)
    {
        parent::__construct(
            errorCode: 'validation_failed',
            status: 422,
            message: 'Validation failed.',
            meta: ['fields' => $fields],
        );
    }
}
