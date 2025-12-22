<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy;

use App\Shared\Domain\Exception\AuthorizationException;

/**
 * Policy checking if manufacturer can be viewed
 */
class CanViewPolicy extends ManufacturerPolicy
{
    /**
     * Assert policy
     * @throws AuthorizationException
     */
    public function assert(): void
    {
        if (!$this->canView()) {
            throw new AuthorizationException("User not authorized to view manufacturers.");
        }
    }
}
