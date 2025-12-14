<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy\Deactivate;

use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Policy\Deactivate\CanDeactivate;
use App\EquipmentRegister\Manufacturer\Domain\Specification\CanManageManufacturers;
use Ecotone\Messaging\Attribute\Interceptor\Before;

/**
 * Policy checking if manufacturer can be deactivated
 */
class CanDeactivatePolicy
{
    /**
     * @param CanManageManufacturers $canManageManufacturers
     */
    public function __construct(private CanManageManufacturers $canManageManufacturers)
    {
    }

    #[Before(pointcut: CanDeactivate::class)]
    public function isSatisfiedBy(
        // #[Header] executorID - jakos tak @todo
    ): void {
        if (!$this->canManageManufacturers->isSatisfiedBy(1)) {
            throw new \Exception("Unauthorized"); // @TODO - custom exception
        }
    }
}