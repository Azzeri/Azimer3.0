<?php
namespace App\Security\User\Application\Query\Repository;
use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerUseCase;
use App\EquipmentRegister\Manufacturer\Application\Query\Dto\ManufacturerQueryModel;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\Security\User\Application\Api\UserUseCase;
use App\Security\User\Application\Query\Dto\UserQueryModel;
use App\Security\User\Application\Query\GetSingleUser;
use Ecotone\Modelling\Attribute\QueryHandler;

/**
 * Repository to retrieve users as query models
 */
interface UserQueryRepository
{
    /**
     * Get list of all manufacturers
     */
    #[QueryHandler(UserUseCase::GET ->value)]
    public function getSingleUser(GetSingleUser $query): ?UserQueryModel;
}
