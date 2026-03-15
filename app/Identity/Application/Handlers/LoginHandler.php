<?php

declare(strict_types=1);

namespace App\Identity\Application\Handlers;

use App\Identity\Application\Contracts\UserRepositoryContract;
use App\Identity\Application\Contracts\TokenManagerContract;
use App\Identity\Application\DTO\LoginDTO;
use App\Identity\Application\Results\UserData;
use App\Identity\Application\Results\LoginResult;
use App\Identity\Application\Exceptions\InvalidCredentials;
use Illuminate\Support\Facades\Hash;

final class LoginHandler
{
    public function __construct(
        private readonly UserRepositoryContract $users,
        private readonly TokenManagerContract $tokens,
    ) {}

    public function handle(LoginDTO $dto): LoginResult
    {

        $user = $this->users->findModelByEmail($dto->email);

        if ($user === null) {
            throw new InvalidCredentials();
        }

        if (!Hash::check($dto->password, $user->password)) {
            throw new InvalidCredentials();
        }

        $token = $this->tokens->issue($user);

        $userData = new UserData(
            id: (int) $user->id,
            name: (string) $user->name,
            email: (string) $user->email,
        );

        return new LoginResult(
            token: $token,
            user: $userData,
        );
    }
}
