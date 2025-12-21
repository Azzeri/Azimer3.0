<?php
namespace App\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerApi;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\Shared\Presentation\Controller\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Controller for getting a list of manufacturers
 */
final readonly class ListManufacturersController extends Controller
{
    /**
     * List all manufacturers
     * 
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function __invoke(ManufacturerApi $api): JsonResponse
    {
        return response()->json(
            $api->list(new GetManufacturersList())
        );
    }
}
