<?php
namespace App\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Application\Api\ManufacturerApi;
use App\EquipmentRegister\Manufacturer\Application\Command\RegisterManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Command\RenameManufacturer;
use App\EquipmentRegister\Manufacturer\Application\Query\GetManufacturersList;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerId;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerName;
use App\Shared\Presentation\Controller\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for manufacturers business actions
 */
final readonly class ManufacturerController extends Controller
{
    /**
     * List all manufcturers
     * 
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function list(ManufacturerApi $api): JsonResponse
    {
        return response()->json(
            $api->list(new GetManufacturersList())
        );
    }

    /**
     * Register a new manufacturer
     * @param Request $request
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function register(Request $request, ManufacturerApi $api): JsonResponse
    {
        $api->register(new RegisterManufacturer(
            ManufacturerId::generate(),
            ManufacturerName::fromString($request->string('name'))
        ));

        return response()->json(['ok'], 201);
    }

    /**
     * Rename the requested manufacturer
     * 
     * @param string $id
     * @param Request $request
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function rename(string $id, Request $request, ManufacturerApi $api): JsonResponse
    {
        $api->rename(new RenameManufacturer(
            ManufacturerId::fromString($id),
            ManufacturerName::fromString($request->string('name'))
        ));

        return response()->json(['ok']);
    }

    /**
     * Deactivate the requested manufacturer
     * 
     * @param string $id
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function deactivate(string $id, ManufacturerApi $api): JsonResponse
    {
        $api->deactivate(
            ManufacturerId::fromString($id)
        );

        return response()->json(['ok']);
    }

    /**
     * Activate the requested manufacturer
     * 
     * @param string $id
     * @param ManufacturerApi $api
     * @return JsonResponse
     */
    public function activate(string $id, ManufacturerApi $api): JsonResponse
    {
        $api->activate(
            ManufacturerId::fromString($id)
        );

        return response()->json(['ok']);
    }
}
