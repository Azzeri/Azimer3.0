<?php
namespace App\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerApi;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\Shared\Presentation\Controller\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Controller for deactivating an existing manufacturer
 */
final readonly class DeactivateManufacturerController extends Controller
{
    /**
     * Deactivate the requested manufacturer
     * 
     * @param string $id
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function __invoke(string $id, ManufacturerApi $api): JsonResponse
    {
        $api->deactivate(
            ManufacturerId::fromString($id)
        );

        return response()->json(['ok']);
    }
}
