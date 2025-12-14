<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Specification;

/**
 * Specification checking if user can view manufacturers data
 */
class CanViewManufacturers
{
    /**
     * Check specification
     * 
     * @param int $userId @todo - value object
     * @return bool
     */
    public function isSatisfiedBy(int $userId): bool
    {
        return true;
    }
}