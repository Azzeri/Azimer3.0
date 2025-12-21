<?php
namespace App\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerApi;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerName;
use App\Shared\Presentation\Controller\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for renaming an existing manufacturer
 */
final readonly class RenameManufacturerController extends Controller
{
    /**
     * Rename the requested manufacturer
     * 
     * @param string $id
     * @param Request $request
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function __invoke(string $id, Request $request, ManufacturerApi $api): JsonResponse
    {
        $request->validate([
            'name' => ['string']
        ]);

        $api->rename(new RenameManufacturer(
            ManufacturerId::fromString($id),
            ManufacturerName::fromString($request->string('name'))
        ));

        return response()->json(['ok']);
    }
}
