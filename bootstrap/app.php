<?php

use App\Shared\Domain\Exception\AuthorizationException;
use App\Shared\Domain\Exception\BusinessRuleException;
use App\Shared\Domain\Exception\InvalidDataException;
use App\Shared\Infrastructure\Laravel\Exception\ApiErrorHelper;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;
use Ecotone\Modelling\AggregateNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Return exception as a HTTP response
 *
 * @param \Throwable $e
 * @param int $status
 * @param bool $overrideOnProduction
 * @return Illuminate\Http\JsonResponse
 */

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        using: function () {
            Route::middleware('auth:sanctum')
                ->prefix('api/manufacturers')
                ->name('manufacturers.')
                ->group(base_path('routes/Api/EquipmentRegister/Manufacturer/routes.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(
            fn(AuthenticationException $e) =>
            ApiErrorHelper::apiError($e, Response::HTTP_UNAUTHORIZED, "Unauthenticated.")
        );
        $exceptions->render(
            fn(AggregateNotFoundException $e) =>
            ApiErrorHelper::apiError($e, Response::HTTP_NOT_FOUND, "Resource not found.")
        );
        $exceptions->render(
            fn(NotFoundHttpException $e) =>
            ApiErrorHelper::apiError($e, Response::HTTP_NOT_FOUND, "HTTP resource not found.")
        );
        $exceptions->render(
            fn(AuthorizationException $e) =>
            ApiErrorHelper::apiError($e, Response::HTTP_FORBIDDEN)
        );
        $exceptions->render(
            fn(InvalidDataException|BusinessRuleException $e) =>
            ApiErrorHelper::apiError($e, Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    })->create();
