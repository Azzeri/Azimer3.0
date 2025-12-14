<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy\Register;

use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Specification\CanManageManufacturers;
use Ecotone\Messaging\Attribute\Interceptor\Before;

/**
 * Policy checking if manufacturer can be registered
 */
class CanRegisterPolicy
{
    /**
     * @param CanManageManufacturers $canManageManufacturers
     */
    public function __construct(private CanManageManufacturers $canManageManufacturers)
    {
    }

    #[Before(pointcut: CanRegister::class)]
    public function isSatisfiedBy(
        RegisterManufacturer $payload,
        // #[Header] executorID - jakos tak @todo
    ): void {
        if (!$this->canManageManufacturers->isSatisfiedBy(1)) {
            throw new \Exception("Unauthorized"); // @TODO - custom exception
        }
    }
}