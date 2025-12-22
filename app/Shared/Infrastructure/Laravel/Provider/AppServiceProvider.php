<?php

namespace App\Shared\Infrastructure\Laravel\Provider;

use App\EquipmentRegister\Manufacturer\Infrastructure\Provider\ManufacturerServiceProvider;
use App\EquipmentRegister\Shared\Infrastructure\Provider\EquipmentRegisterServiceProvider;
use Illuminate\Support\ServiceProvider;

/**
 * Default Laravel service provider
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * @return void
     */
    public function register(): void
    {
        $this->app->register(ManufacturerServiceProvider::class);
        $this->app->register(EquipmentRegisterServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     * @return void
     */
    public function boot(): void
    {
    }
}
