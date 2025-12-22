<?php
namespace App\EquipmentRegister\Manufacturer\Domain\ValueObject;

/**
 * Possible lifecycle statuses of an equipment manufacturer
 */
enum ManufacturerStatus: string
{
    case ACTIVE = 'Active';
    case INACTIVE = 'Inactive';

    /**
     * @return bool
     */
    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }
}