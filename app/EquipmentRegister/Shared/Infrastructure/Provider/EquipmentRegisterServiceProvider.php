<?php
namespace App\EquipmentRegister\Shared\Infrastructure\Provider;

use App\EquipmentRegister\Shared\Domain\Factory\EquipmentManagerFactory;
use App\EquipmentRegister\Shared\Infrastructure\Factory\SecurityEquipmentManagerFactory;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for equipment register module
 */
class EquipmentRegisterServiceProvider extends ServiceProvider
{
    /**
     * Register services
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(
            EquipmentManagerFactory::class,
            SecurityEquipmentManagerFactory::class
        );
    }
}