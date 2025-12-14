<?php
namespace App\EquipmentRegister\Manufacturer\Infrastructure\Repository;

use App\EquipmentRegister\Manufacturer\Application\Query\Dto\ManufacturerQueryModel;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\EquipmentRegister\Manufacturer\Application\Query\Repository\ManufacturerQueryRepository;
use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;

/**
 * Eloquent repository of {@see ManufacturerQueryRepository}
 */
final readonly class ManufacturerQueryModelEloquentRepository implements ManufacturerQueryRepository
{
    /**
     * @inheritDoc
     */
    public function getList(GetManufacturersList $query): array
    {
        $manufacturers = Manufacturer::all();

        return $manufacturers->map(fn(Manufacturer $m) => new ManufacturerQueryModel(
            id: $m->id,
            name: $m->name,
            status: $m->status,
        ))->all();
    }
}