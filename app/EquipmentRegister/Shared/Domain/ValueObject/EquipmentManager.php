<?php

namespace App\EquipmentRegister\Shared\Domain\ValueObject;

/**
 * Value object representing equipment manager in system
 */
final readonly class EquipmentManager
{
    /**
     * @return bool
     */
    public function canManageManufacturers(): bool
    {
        return true;
    }

    /**
     * @return bool
     */
    public function canViewManufacturers(): bool
    {
        return true;
    }
}
