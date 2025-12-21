<?php
namespace App\Shared\Infrastructure\Ecotone\Interceptor;

use Ecotone\Messaging\Attribute\Interceptor\Before;

/**
 * Custom interceptor adding authenticated user ID to every action in system
 */
final class ExecutorMetadataInterceptor
{
    /**
     * Add executor ID
     * 
     * @return array{executorId: int|string|null}
     */
    #[Before(pointcut: "App\\*", changeHeaders: true)]
    public function add(): array
    {
        return ["executorId" => auth()?->id()];
    }
}
