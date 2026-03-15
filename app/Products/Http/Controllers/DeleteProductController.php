<?php

declare(strict_types=1);

namespace App\Products\Http\Controllers;

use App\Products\Application\Handlers\DeleteProductHandler;
use Illuminate\Http\Response;

final class DeleteProductController
{
    public function __construct(
        private readonly DeleteProductHandler $handler,
    ) {}

    public function __invoke(int $id): Response
    {
        $this->handler->handle($id);

        return response()->noContent();
    }
}
