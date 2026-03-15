<?php

use App\Shared\Http\ApiResponse;
use App\Shared\Http\HttpError;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e): bool {
            return $request->is('api/*') || $request->expectsJson();
        });

        $exceptions->render(function (HttpError $e, Request $request) {
            return ApiResponse::error($e);
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            return ApiResponse::validation($e->errors());
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return ApiResponse::standard('unauthenticated', 401);
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) {
            return ApiResponse::standard('forbidden', 403);
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return ApiResponse::standard('not_found', 404);
        });

        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            return ApiResponse::standard('method_not_allowed', 405);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $status = (int) $e->getStatusCode();

            $code = match ($status) {
                400 => 'bad_request',
                401 => 'unauthenticated',
                403 => 'forbidden',
                404 => 'not_found',
                405 => 'method_not_allowed',
                409 => 'conflict',
                415 => 'unsupported_media_type',
                422 => 'validation_failed',
                429 => 'too_many_requests',
                default => 'http_error',
            };

            return ApiResponse::standard($code, $status, ['status' => $status]);
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            return ApiResponse::standard('internal_error', 500);
        });
    })
    ->create();
