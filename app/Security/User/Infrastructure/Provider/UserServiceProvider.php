<?php
namespace App\Security\User\Infrastructure\Provider;

use App\Security\User\Application\Query\Repository\UserQueryRepository;
use App\Security\User\Infrastructure\Repository\UserQueryModelEloquentRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for manufacturers module
 */
class UserServiceProvider extends ServiceProvider
{
    /**
     * Register services
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(
            UserQueryRepository::class,
            UserQueryModelEloquentRepository::class
        );
    }
}