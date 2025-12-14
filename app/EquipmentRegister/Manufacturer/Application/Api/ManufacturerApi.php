<?php
namespace App\EquipmentRegister\Manufacturer\Application\Api;

use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use Ecotone\Messaging\Attribute\BusinessMethod;
use App\EquipmentRegister\Manufacturer\Application\Query\Dto\ManufacturerQueryModel;
use Ecotone\Modelling\Attribute\Identifier;

/**
 * Interface defining manufacturer business use cases
 */
interface ManufacturerApi
{
    #[BusinessMethod(ManufacturerUseCase::LIST ->value)]
    /**
     * Get list of all manufacturers
     *
     * @param GetManufacturersList $query
     * @return list<ManufacturerQueryModel>
     */
    public function list(GetManufacturersList $query): array;

    /**
     * Register a new manufacturer
     * @param RegisterManufacturer $command
     * @return void
     */
    #[BusinessMethod(ManufacturerUseCase::REGISTER->value)]
    public function register(RegisterManufacturer $command): void;

    /**
     * Rename the requested manufacturer
     * @param RenameManufacturer $command
     * @return void
     */
    #[BusinessMethod(ManufacturerUseCase::RENAME->value)]
    public function rename(RenameManufacturer $command): void;

    /**
     * Deactivate the requested manufacturer
     * @return void
     */
    #[BusinessMethod(ManufacturerUseCase::DEACTIVATE->value)]
    public function deactivate(#[Identifier()] ManufacturerId $id): void;

    /**
     * Activate the requested manufacturer
     * @return void
     */
    #[BusinessMethod(ManufacturerUseCase::ACTIVATE->value)]
    public function activate(#[Identifier] ManufacturerId $id): void;
}