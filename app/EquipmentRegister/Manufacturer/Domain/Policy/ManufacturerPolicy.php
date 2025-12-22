<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Policy;

use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Specification\CanManageManufacturers;
use App\EquipmentRegister\Manufacturer\Domain\Specification\CanViewManufacturers;
use App\EquipmentRegister\Manufacturer\Domain\Specification\IsManufacturerActive;
use App\EquipmentRegister\Shared\Domain\Factory\EquipmentManagerFactory;
use App\EquipmentRegister\Shared\Domain\ValueObject\EquipmentManager;

/**
 * Common policy operations for manufacturers
 */
abstract class ManufacturerPolicy
{
    /**
     * Constructor
     */
    public function __construct(
        protected EquipmentManagerFactory $equipmentManagerFactory,
        protected CanManageManufacturers $canManageManufacturers,
        protected CanViewManufacturers $canViewManufacturers,
        protected IsManufacturerActive $isManufacturerActive
    ) {
    }

    /**
     * @param Manufacturer $manufacturer
     * @return bool
     */
    protected function isActive(Manufacturer $manufacturer): bool
    {
        return $this->isManufacturerActive->isSatisfiedBy($manufacturer);
    }

    /**
     * @return bool
     */
    protected function canManage(): bool
    {
        return $this->canManageManufacturers->isSatisfiedBy($this->getEquipmentManager());
    }

    /**
     * @return bool
     */
    protected function canView(): bool
    {
        return $this->canViewManufacturers->isSatisfiedBy($this->getEquipmentManager());
    }

    /**
     * @return EquipmentManager
     */
    protected function getEquipmentManager(): EquipmentManager
    {
        return $this->equipmentManagerFactory->create();
    }
}