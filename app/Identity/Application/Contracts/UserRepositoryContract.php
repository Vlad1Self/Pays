<?php

declare(strict_types=1);

namespace App\Identity\Application\Contracts;

use App\Identity\Application\Results\UserData;
use App\Identity\Models\User;

interface UserRepositoryContract
{
    public function getDataById(int $id): ?UserData;

    public function getDataByEmail(string $email): ?UserData;

    public function findModelById(int $id): ?User;

    public function findModelByEmail(string $email): ?User;

    public function existsByEmail(string $email): bool;

    public function save(User $user): User;
}
