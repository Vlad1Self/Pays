<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Persistence;

use App\Identity\Application\Contracts\UserRepositoryContract;
use App\Identity\Application\Results\UserData;
use App\Identity\Models\User;

final class EloquentUserRepository implements UserRepositoryContract
{
    public function getDataById(int $id): ?UserData
    {
        $row = User::query()
            ->select(['id', 'name', 'email'])
            ->whereKey($id)
            ->first();

        if ($row === null) {
            return null;
        }

        return new UserData(
            id: (int) $row->id,
            name: (string) $row->name,
            email: (string) $row->email,
        );
    }

    public function getDataByEmail(string $email): ?UserData
    {
        $row = User::query()
            ->select(['id', 'name', 'email'])
            ->where('email', $email)
            ->first();

        if ($row === null) {
            return null;
        }

        return new UserData(
            id: (int) $row->id,
            name: (string) $row->name,
            email: (string) $row->email,
        );
    }

    public function findModelById(int $id): ?User
    {
        return User::query()
            ->whereKey($id)
            ->first();
    }

    public function findModelByEmail(string $email): ?User
    {
        return User::query()
            ->where('email', $email)
            ->first();
    }

    public function existsByEmail(string $email): bool
    {
        return User::query()
            ->where('email', $email)
            ->exists();
    }

    public function save(User $user): User
    {
        $user->save();

        $user->refresh();

        return $user;
    }
}
