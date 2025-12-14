<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy\Activate;

use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Specification\CanManageManufacturers;
use Ecotone\Messaging\Attribute\Interceptor\Before;

/**
 * Policy checking if manufacturer can be activated
 */
class CanActivatePolicy
{
    /**
     * @param CanManageManufacturers $canManageManufacturers
     */
    public function __construct(private CanManageManufacturers $canManageManufacturers)
    {
    }

    #[Before(pointcut: CanActivate::class)]
    public function isSatisfiedBy(
        // #[Header] executorID - jakos tak @todo
    ): void {
        if (!$this->canManageManufacturers->isSatisfiedBy(1)) {
            throw new \Exception("Unauthorized"); // @TODO - custom exception
        }
    }
}