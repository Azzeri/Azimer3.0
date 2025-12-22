<?php
namespace App\EquipmentRegister\Manufacturer\Application\Query\Repository;
use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerUseCase;
use App\EquipmentRegister\Manufacturer\Application\Query\Dto\ManufacturerQueryModel;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use Ecotone\Modelling\Attribute\QueryHandler;

/**
 * Repository to retrieve manufacturers as query models
 */
interface ManufacturerQueryRepository
{
    /**
     * Get list of all manufacturers
     * @return list<ManufacturerQueryModel>
     */
    #[QueryHandler(ManufacturerUseCase::LIST ->value)]
    public function getList(GetManufacturersList $query): array;
}
