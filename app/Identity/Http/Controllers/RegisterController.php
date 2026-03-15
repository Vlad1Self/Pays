<?php

declare(strict_types=1);

namespace App\Identity\Http\Controllers;

use App\Identity\Application\DTO\RegisterDTO;
use App\Identity\Application\Handlers\RegisterHandler;
use App\Identity\Http\Requests\RegisterRequest;
use App\Identity\Http\Resources\AuthResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class RegisterController
{
    public function __construct(
        private readonly RegisterHandler $handler,
    ) {}

    public function __invoke(RegisterRequest $request): JsonResource
    {
        $dto = RegisterDTO::fromArray($request->validated());

        $result = $this->handler->handle($dto);

        return new AuthResource($result);
    }
}
