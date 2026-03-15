<?php

declare(strict_types=1);

namespace App\Identity\Http\Controllers;

use App\Identity\Application\Handlers\LogoutHandler;
use App\Identity\Models\User;
use App\Shared\Http\ApiResponse;
use Illuminate\Http\Request;

final class LogoutController
{
    public function __construct(
        private readonly LogoutHandler $handler,
    ) {}

    public function __invoke(Request $request)
    {
        $user = $request->user();

        $this->handler->handle($user);

        return ApiResponse::success([], 204);
    }
}
