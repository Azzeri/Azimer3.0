<?php
namespace App\EquipmentRegister\Manufacturer\Infrastructure\Provider;

use App\EquipmentRegister\Manufacturer\Application\Query\Repository\ManufacturerQueryRepository;
use App\EquipmentRegister\Manufacturer\Infrastructure\Repository\ManufacturerQueryModelEloquentRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider fro manufacturers module
 */
class ManufacturerServiceProvider extends ServiceProvider
{
    /**
     * Retgister services
     * @return void
     */
    public function register(): void
    {
        // Bind interfejsu do implementacji
        $this->app->singleton(
            ManufacturerQueryRepository::class,
            ManufacturerQueryModelEloquentRepository::class
        );
    }
}