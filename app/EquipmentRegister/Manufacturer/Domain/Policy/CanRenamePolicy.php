<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy;

use App\Shared\Domain\Exception\AuthorizationException;

/**
 * Policy checking if manufacturer can be renamed
 */
class CanRenamePolicy extends ManufacturerPolicy
{
    /**
     * Assert policy
     * @throws AuthorizationException
     */
    public function assert(): void
    {
        if (!$this->canManage()) {
            throw new AuthorizationException("User not authorized to rename manufacturers.");
        }
    }
}