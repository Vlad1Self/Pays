<?php

namespace App\Identity\Application\Exceptions;

use App\Shared\Http\HttpError;

final class InvalidCredentials extends HttpError
{
    public function __construct()
    {
        parent::__construct(
            errorCode: 'invalid_credentials',
            status: 401,
            message: 'Invalid credentials.',
            meta: [],
        );
    }
}
