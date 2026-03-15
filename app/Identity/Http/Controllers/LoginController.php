<?php

declare(strict_types=1);

namespace App\Identity\Http\Controllers;

use App\Identity\Application\DTO\LoginDTO;
use App\Identity\Application\Handlers\LoginHandler;
use App\Identity\Http\Requests\LoginRequest;
use App\Identity\Http\Resources\AuthResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class LoginController
{
    public function __construct(
        private readonly LoginHandler $handler,
    ) {}

    public function __invoke(LoginRequest $request): JsonResource
    {
        $dto = LoginDTO::fromArray($request->validated());

        $result = $this->handler->handle($dto);

        return new AuthResource($result);
    }
}
