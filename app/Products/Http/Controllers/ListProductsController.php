<?php

declare(strict_types=1);

namespace App\Products\Http\Controllers;

use App\Products\Application\Handlers\ListProductsHandler;
use App\Products\Http\Requests\ListProductsRequest;
use App\Products\Http\Resources\ListProductsResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class ListProductsController
{
    public function __construct(
        private readonly ListProductsHandler $handler,
    ) {}

    public function __invoke(ListProductsRequest $request): JsonResource
    {
        $data = $request->validated();

        $limit = array_key_exists('limit', $data) ? (int) $data['limit'] : 10;
        $offset = array_key_exists('offset', $data) ? (int) $data['offset'] : 0;

        $result = $this->handler->handle($limit, $offset);

        return new ListProductsResource($result);
    }
}
