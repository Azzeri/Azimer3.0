<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy\Deactivate;

use App\EquipmentRegister\Manufacturer\Domain\Policy\Deactivate\CanDeactivate;
use App\EquipmentRegister\Manufacturer\Domain\Specification\CanManageManufacturers;
use App\Shared\Domain\Exception\AuthorizationException;
use Ecotone\Messaging\Attribute\Interceptor\Before;
use Ecotone\Messaging\Attribute\Parameter\Header;

/**
 * Policy checking if manufacturer can be deactivated
 */
class CanDeactivatePolicy
{
    /**
     * @param CanManageManufacturers $canManageManufacturers
     */
    public function __construct(private CanManageManufacturers $canManageManufacturers)
    {
    }

    /**
     * Check policy
     * @param string $executorId
     * @throws AuthorizationException
     * @return void
     */
    #[Before(pointcut: CanDeactivate::class)]
    public function isSatisfiedBy(#[Header("executorId")] string $executorId): void
    {
        if (!$this->canManageManufacturers->isSatisfiedBy((int) $executorId)) {
            throw new AuthorizationException("User not authorized to deactivate manufacturers.");
        }
    }
}