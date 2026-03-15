<?php

declare(strict_types=1);

namespace App\Identity\Application\Handlers;

use App\Identity\Application\Contracts\UserRepositoryContract;
use App\Identity\Application\Contracts\TokenManagerContract;
use App\Identity\Application\DTO\RegisterDTO;
use App\Identity\Application\Results\UserData;
use App\Identity\Application\Results\RegisterResult;
use App\Identity\Application\Exceptions\EmailAlreadyTaken;
use App\Identity\Models\User;
use Illuminate\Support\Facades\Hash;

final class RegisterHandler
{
    public function __construct(
        private readonly UserRepositoryContract $users,
        private readonly TokenManagerContract $tokens,
    ) {}

    public function handle(RegisterDTO $dto): RegisterResult
    {

        if ($this->users->existsByEmail($dto->email)) {
            throw new EmailAlreadyTaken($dto->email);
        }

        $user = new User();
        $user->name = $dto->name;
        $user->email = $dto->email;
        $user->password = Hash::make($dto->password);

        $user = $this->users->save($user);

        $token = $this->tokens->issue($user);

        $userData = new UserData(
            id: (int) $user->id,
            name: (string) $user->name,
            email: (string) $user->email,
        );

        return new RegisterResult(
            token: $token,
            user: $userData,
        );
    }
}
