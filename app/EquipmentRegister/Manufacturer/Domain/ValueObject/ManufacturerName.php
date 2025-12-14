<?php
namespace App\EquipmentRegister\Manufacturer\Domain\ValueObject;

use App\Shared\Domain\ValueObject\BoundedStringValueObject;
use App\Shared\Domain\ValueObject\ValueObjectLength;

/**
 * Name of an equiment manufacturer
 */
final readonly class ManufacturerName extends BoundedStringValueObject
{
    /**
     * @inheritDoc
     * @return ValueObjectLength
     */
    protected function length(): ValueObjectLength
    {
        return new ValueObjectLength(1, 255);
    }
}