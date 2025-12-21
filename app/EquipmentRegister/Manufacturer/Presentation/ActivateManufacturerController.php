<?php
namespace App\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerApi;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use Illuminate\Http\JsonResponse;

/**
 * Controller for activating an existing manufacturer
 */
final readonly class ActivateManufacturerController
{
    /**
     * Activate the requested manufacturer
     * 
     * @param string $id
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function __invoke(string $id, ManufacturerApi $api): JsonResponse
    {
        $api->activate(
            ManufacturerId::fromString($id)
        );

        return response()->json(['ok']);
    }
}
