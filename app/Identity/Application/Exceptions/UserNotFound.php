<?php

declare(strict_types=1);

namespace App\Identity\Application\Exceptions;

use App\Shared\Http\HttpError;

final class UserNotFound extends HttpError
{
    public function __construct()
    {
        parent::__construct(
            errorCode: 'user_not_found',
            status: 404,
            message: 'User not found.',
            meta: [],
        );
    }
}
