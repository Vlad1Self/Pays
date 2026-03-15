<?php

declare(strict_types=1);

namespace App\Identity\Application\Handlers;

use App\Identity\Application\Contracts\UserRepositoryContract;
use App\Identity\Application\Results\UserData;
use App\Identity\Application\Exceptions\UserNotFound;

final class MeHandler
{
    public function __construct(
        private readonly UserRepositoryContract $users,
    ) {}

    public function handle(int $userId): UserData
    {
        $user = $this->users->getDataById($userId);

        if ($user === null) {
            throw new UserNotFound();
        }

        return $user;
    }
}
