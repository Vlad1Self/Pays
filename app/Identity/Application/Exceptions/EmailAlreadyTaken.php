<?php

declare(strict_types=1);

namespace App\Identity\Application\Exceptions;

use App\Shared\Http\HttpError;

final class EmailAlreadyTaken extends HttpError
{
    public function __construct(string $email)
    {
        parent::__construct(
            errorCode: 'email_already_taken',
            status: 422,
            meta: ['email' => $email],
            message: 'User with this email already exists.',
        );
    }
}
