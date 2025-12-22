<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Specification;

use App\EquipmentRegister\Shared\Domain\ValueObject\EquipmentManager;

/**
 * Specification checking if user can manage manufacturers
 */
class CanManageManufacturers
{
    /**
     * Check specification
     * 
     * @param EquipmentManager $equipmentManager
     * @return bool
     */
    public function isSatisfiedBy(EquipmentManager $equipmentManager): bool
    {
        return $equipmentManager->canManageManufacturers();
    }
}