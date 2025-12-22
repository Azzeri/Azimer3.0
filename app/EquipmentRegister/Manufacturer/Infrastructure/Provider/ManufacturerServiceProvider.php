<?php
namespace App\EquipmentRegister\Manufacturer\Infrastructure\Provider;

use App\EquipmentRegister\Manufacturer\Application\Query\Repository\ManufacturerQueryRepository;
use App\EquipmentRegister\Manufacturer\Infrastructure\Repository\ManufacturerQueryModelEloquentRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for manufacturers module
 */
class ManufacturerServiceProvider extends ServiceProvider
{
    /**
     * Register services
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(
            ManufacturerQueryRepository::class,
            ManufacturerQueryModelEloquentRepository::class
        );
    }
}