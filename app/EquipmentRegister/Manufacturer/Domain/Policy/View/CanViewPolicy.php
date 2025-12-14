<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy\View;

use App\EquipmentRegister\Manufacturer\Domain\Specification\CanViewManufacturers;
use App\Shared\Domain\Exception\AuthorizationException;
use Ecotone\Messaging\Attribute\Interceptor\Before;
use Ecotone\Messaging\Attribute\Parameter\Header;

/**
 * Policy checking if manufacturer can be viewed
 */
class CanViewPolicy
{
    /**
     * @param CanViewManufacturers $canManageManufacturers
     */
    public function __construct(private CanViewManufacturers $canViewManufacturers)
    {
    }

    /**
     * Check policy
     * @param string $executorId
     * @throws AuthorizationException
     * @return void
     */
    #[Before(pointcut: CanView::class)]
    public function isSatisfiedBy(
        #[Header("executorId")] string $executorId
    ): void {
        if (!$this->canViewManufacturers->isSatisfiedBy((int) $executorId)) {
            throw new AuthorizationException("User not authorized to view manufacturers.");
        }
    }
}