<?php

declare(strict_types=1);

namespace App\Identity\Http\Controllers;

use App\Identity\Application\Handlers\MeHandler;
use App\Identity\Http\Resources\UserResource;
use App\Shared\Http\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MeController
{
    public function __construct(
        private readonly MeHandler $handler,
    ) {}

    public function __invoke(Request $request): JsonResource
    {
        $user = $request->user();

        $data = $this->handler->handle((int) $user->id);

        return new UserResource($data);
    }
}
