<?php
namespace App\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerApi;
use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerName;
use App\Shared\Presentation\Controller\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for registering a new manufacturer
 */
final readonly class RegisterManufacturerController extends Controller
{
    /**
     * Register a new manufacturer
     * 
     * @param Request $request
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function __invoke(Request $request, ManufacturerApi $api): JsonResponse
    {
        $request->validate([
            'name' => ['string']
        ]);


        $api->register(new RegisterManufacturer(
            ManufacturerId::generate(),
            ManufacturerName::fromString($request->string('name'))
        ));

        return response()->json(['ok'], 201);
    }
}
