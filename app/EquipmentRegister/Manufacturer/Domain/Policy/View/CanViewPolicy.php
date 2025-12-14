<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy\View;

use App\EquipmentRegister\Manufacturer\Domain\Specification\CanViewManufacturers;
use Ecotone\Messaging\Attribute\Interceptor\Before;

/**
 * Policy checking if manufacturer can be viewed
 */
class CanViewPolicy
{
    /**
     * @param CanViewManufacturers $canManageManufacturers
     */
    public function __construct(private CanViewManufacturers $canViewManufacturers)
    {
    }

    #[Before(pointcut: CanView::class)]
    public function isSatisfiedBy(
        // #[Header] executorID - jakos tak @todo
    ): void {
        if (!$this->canViewManufacturers->isSatisfiedBy(1)) {
            throw new \Exception("Unauthorized"); // @TODO - custom exception
        }
    }
}