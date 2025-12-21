<?php

namespace Tests;

/**
 * Abstract class for feature tests common behavior
 */
abstract class FeatureTestCase extends TestCase
{
    /**
     * @return string[]
     */
    public static function standardOkResponseJson(): array
    {
        return ['ok'];
    }

    /**
     * @return array{error: string}
     */
    public static function standardUnauthenticatedResponseJson(): array
    {
        return self::standardApiExceptionResponseJson('Unauthenticated.');
    }

    /**
     * @return array{error: string}
     */
    public static function standardHttpNotFoundResponseJson(): array
    {
        return self::standardApiExceptionResponseJson('HTTP resource not found.');
    }

    /**
     * @return array{error: string}
     */
    public static function standardResourceNotFoundResponseJson(): array
    {
        return self::standardApiExceptionResponseJson('Resource not found.');
    }

    /**
     * @param string
     * @return array{error: string}
     */
    public static function standardApiExceptionResponseJson(string $message): array
    {
        return ['error' => $message];
    }
}
