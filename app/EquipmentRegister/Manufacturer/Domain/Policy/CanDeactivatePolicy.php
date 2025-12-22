<?php

namespace App\EquipmentRegister\Manufacturer\Domain\Policy;

use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;
use App\Shared\Domain\Exception\AuthorizationException;
use App\Shared\Domain\Exception\BusinessRuleException;

/**
 * Policy checking if manufacturer can be deactivated
 */
class CanDeactivatePolicy extends ManufacturerPolicy
{
    /**
     * Assert policy
     * @throws AuthorizationException|BusinessRuleException
     */
    public function assert(Manufacturer $manufacturer): void
    {
        if (!$this->canManage()) {
            throw new AuthorizationException("User not authorized to deactivate manufacturers.");
        }

        if (!$this->isActive($manufacturer)) {
            throw new BusinessRuleException("Manufacturer is already inactive.");
        }
    }
}