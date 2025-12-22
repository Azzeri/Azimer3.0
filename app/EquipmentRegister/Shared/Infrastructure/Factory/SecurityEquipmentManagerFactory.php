<?php
namespace App\EquipmentRegister\Shared\Infrastructure\Factory;

use App\EquipmentRegister\Shared\Domain\Factory\EquipmentManagerFactory;
use App\EquipmentRegister\Shared\Domain\ValueObject\EquipmentManager;

/**
 * Factory to create instances of equipment managers based on user from security context
 * @TODO - refactor when security is ready
 */
final readonly class SecurityEquipmentManagerFactory implements EquipmentManagerFactory
{
    /**
     * @inheritDoc
     */
    public static function create(): EquipmentManager
    {
        return new EquipmentManager();
    }
}