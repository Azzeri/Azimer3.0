<?php
namespace App\EquipmentRegister\Manufacturer\Application\Query\Dto;

/**
 * Query model representing a single manufacturer
 */
final readonly class ManufacturerQueryModel
{
    /**
     * Constructor
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $status
    ) {
    }
}