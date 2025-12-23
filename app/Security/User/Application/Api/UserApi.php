<?php
namespace App\Security\User\Application\Api;

use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\Security\User\Application\Api\UserUseCase;
use App\Security\User\Application\Query\Dto\UserQueryModel;
use App\Security\User\Application\Query\GetSingleUser;
use Ecotone\Messaging\Attribute\BusinessMethod;
use App\EquipmentRegister\Manufacturer\Application\Query\Dto\ManufacturerQueryModel;
use Ecotone\Modelling\Attribute\Identifier;

/**
 * Interface defining system users business use cases
 */
interface UserApi
{
    /**
     * Get details of a single user
     * @return list<ManufacturerQueryModel>
     */
    #[BusinessMethod(UserUseCase::GET->value)]
    public function get(GetSingleUser $query): UserQueryModel;

    // /**
    //  * Get list of all manufacturers
    //  *
    //  * @param GetManufacturersList $query
    //  * @return list<ManufacturerQueryModel>
    //  */
    // #[BusinessMethod(ManufacturerUseCase::LIST ->value)]
    // public function list(GetManufacturersList $query): array;

    // /**
    //  * Register a new manufacturer
    //  * @param RegisterManufacturer $command
    //  * @return void
    //  */
    // #[BusinessMethod(ManufacturerUseCase::REGISTER->value)]
    // public function register(RegisterManufacturer $command): void;

    // /**
    //  * Rename the requested manufacturer
    //  * @param RenameManufacturer $command
    //  * @return void
    //  */
    // #[BusinessMethod(ManufacturerUseCase::RENAME->value)]
    // public function rename(RenameManufacturer $command): void;

    // /**
    //  * Deactivate the requested manufacturer
    //  * @return void
    //  */
    // #[BusinessMethod(ManufacturerUseCase::DEACTIVATE->value)]
    // public function deactivate(#[Identifier] ManufacturerId $id): void;

    // /**
    //  * Activate the requested manufacturer
    //  * @return void
    //  */
    // #[BusinessMethod(ManufacturerUseCase::ACTIVATE->value)]
    // public function activate(#[Identifier] ManufacturerId $id): void;
}