<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Specification;

use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;

/**
 * Specification checking if manufacturer is active
 */
class IsManufacturerActive
{
    /**
     * Check specification
     * 
     * @param Manufacturer $manufacturer
     * @return bool
     */
    public function isSatisfiedBy(Manufacturer $manufacturer): bool
    {
        return $manufacturer->status()->isActive();
    }
}