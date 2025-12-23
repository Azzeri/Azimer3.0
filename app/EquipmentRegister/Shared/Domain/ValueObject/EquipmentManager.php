<?php

namespace App\EquipmentRegister\Shared\Domain\ValueObject;

use App\EquipmentRegister\Manufacturer\Domain\Resource\ManufacturerResource;
use Arr;
use Illuminate\Support\Collection;

/**
 * Value object representing equipment manager in system
 */
final readonly class EquipmentManager
{
    /**
     * Constructor
     * @param Collection<int, ManufacturerResource> $manufacturerResources
     */
    public function __construct(
        private Collection $manufacturerResources
    ) {
    }

    /**
     * @return bool
     */
    public function canManageManufacturers(): bool
    {
        return $this->manufacturerResources->contains(ManufacturerResource::MANAGE->value);
    }

    /**
     * @return bool
     */
    public function canViewManufacturers(): bool
    {
        return $this->manufacturerResources->contains(ManufacturerResource::VIEW->value);
    }
}
