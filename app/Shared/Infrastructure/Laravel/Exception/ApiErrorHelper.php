<?php
namespace App\Shared\Infrastructure\Laravel\Exception;

use Illuminate\Http\JsonResponse;

/**
 * Helper for standard API errors
 */
class ApiErrorHelper
{
    /**
     * Return a structured and common response
     * 
     * @param \Throwable $e
     * @param int $status
     * @param mixed $message
     * @return JsonResponse
     */
    public static function apiError(\Throwable $e, int $status, ?string $message = null): JsonResponse
    {
        return response()->json([
            'error' => $message ?: $e->getMessage(),
        ], $status);
    }
}
