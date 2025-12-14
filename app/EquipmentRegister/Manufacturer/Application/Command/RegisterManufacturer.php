<?php
namespace App\EquipmentRegister\Manufacturer\Application\Command;

use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerName;

/**
 * Command to register a new manufacturer
 */

final readonly class RegisterManufacturer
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