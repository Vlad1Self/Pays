<?php

declare(strict_types=1);

namespace App\Shared\Http;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    public static function success(array $data = [], int $status = 200): JsonResponse
    {
        return response()->json($data, $status);
    }

    public static function error(HttpError $error): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => $error->code(),
                'message' => $error->getMessage(),
                'meta' => (object) $error->meta(),
            ],
        ], $error->status());
    }

    public static function validation(array $fields): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => 'validation_failed',
                'message' => 'Validation failed.',
                'meta' => [
                    'fields' => $fields,
                ],
            ],
        ], 422);
    }

    public static function standard(string $code, int $status, array $meta = []): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => $code,
                'message' => str_replace('_', ' ', ucfirst($code)) . '.',
                'meta' => (object) $meta,
            ],
        ], $status);
    }
}
