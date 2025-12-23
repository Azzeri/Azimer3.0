<?php
namespace App\Security\User\Infrastructure\Repository;

use App\EquipmentRegister\Manufacturer\Application\Query\Dto\ManufacturerQueryModel;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\EquipmentRegister\Manufacturer\Application\Query\Repository\ManufacturerQueryRepository;
use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Policy\CanViewPolicy;
use App\Security\User\Application\Query\Dto\UserQueryModel;
use App\Security\User\Application\Query\GetSingleUser;
use App\Security\User\Application\Query\Repository\UserQueryRepository;
use App\Security\User\Domain\User;

/**
 * Eloquent repository of {@see UserQueryRepository}
 */
final readonly class UserQueryModelEloquentRepository implements UserQueryRepository
{
    // /**
    //  * Construct 
    //  */
    // public function __construct(
    //     private CanViewPolicy $canViewPolicy,
    // ) {
    // }

    /**
     * @inheritDoc
     */
    public function getSingleUser(GetSingleUser $query): ?UserQueryModel
    {
        $user = User::with('roles.resources')->find($query->id);

        if (!$user) {
            return null;
        }

        $roles = $user->roles
            ->pluck('name')
            ->values()
            ->all();

        $resources = $user->roles
            ->flatMap(fn($role) => $role->resources)
            ->pluck('name')
            ->unique()
            ->values()
            ->all();

        return new UserQueryModel(
            $user->id,
            $user->first_name,
            $user->status,
            $roles,
            $resources
        );
    }

}