<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Specification;

use App\EquipmentRegister\Shared\Domain\ValueObject\EquipmentManager;

/**
 * Specification checking if user can view manufacturers data
 */
class CanViewManufacturers
{
    /**
     * Check specification
     * 
     * @param EquipmentManager $equipmentManager
     * @return bool
     */
    public function isSatisfiedBy(EquipmentManager $equipmentManager): bool
    {
        return $equipmentManager->canViewManufacturers();
    }
}