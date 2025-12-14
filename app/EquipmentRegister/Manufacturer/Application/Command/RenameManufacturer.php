<?php
namespace App\EquipmentRegister\Manufacturer\Application\Command;

use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerName;

/**
 * Command to rename a new manufacturer
 */
final readonly class RenameManufacturer
{
    /**
     * @param ManufacturerId $id
     * @param ManufacturerName $name
     */
    public function __construct(
        public ManufacturerId $id,
        public ManufacturerName $name
    ) {
    }
}