<?php
namespace App\EquipmentRegister\Shared\Domain\Factory;

use App\EquipmentRegister\Shared\Domain\ValueObject\EquipmentManager;

/**
 * Factory to create instances of equipment managers
 */
interface EquipmentManagerFactory
{
    /**
     * @return void
     */
    public static function create(): EquipmentManager;
}