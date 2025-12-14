<?php

use App\Shared\Domain\Exception\AuthorizationException;
use App\Shared\Domain\Exception\InvalidDataException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Return exception as a HTTP response
 *
 * @param Throwable $e
 * @param int $status
 * @param bool $overrideOnProduction
 * @return Illuminate\Http\JsonResponse
 */
function apiError(Throwable $e, int $status, bool $overrideOnProduction = false): JsonResponse
{
    return response()->json([
        'error' => app()->isProduction() && $overrideOnProduction
            ? 'Internal Server Error'
            : $e->getMessage(),
    ], $status);
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(
            fn(AuthorizationException $e) =>
            apiError($e, Response::HTTP_FORBIDDEN)
        );
        $exceptions->render(
            fn(InvalidDataException $e) =>
            apiError($e, Response::HTTP_UNPROCESSABLE_ENTITY)
        );
        $exceptions->render(
            fn(Throwable $e) =>
            apiError($e, Response::HTTP_INTERNAL_SERVER_ERROR)
        );
    })->create();
