<?php
namespace App\EquipmentRegister\Shared\Infrastructure\Factory;

use App\EquipmentRegister\Manufacturer\Domain\Resource\ManufacturerResource;
use App\EquipmentRegister\Shared\Domain\Factory\EquipmentManagerFactory;
use App\EquipmentRegister\Shared\Domain\ValueObject\EquipmentManager;
use App\Security\User\Application\Api\UserApi;
use App\Security\User\Application\Query\GetSingleUser;

/**
 * Factory to create instances of equipment managers based on user from security context
 */
final readonly class SecurityEquipmentManagerFactory implements EquipmentManagerFactory
{
    public function __construct(
        private UserApi $userApi
    ) {

    }

    /**
     * @inheritDoc
     */
    public function create(): EquipmentManager
    {
        $userId = auth()->id();
        $user = $this->userApi->get(new GetSingleUser($userId));
        $resources = collect($user->resources)
            ->filter(
                fn($resource) => ManufacturerResource::tryFrom($resource) !== null
            );

        return new EquipmentManager($resources);
    }

}