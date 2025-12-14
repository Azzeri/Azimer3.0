<?php
namespace App\EquipmentRegister\Manufacturer\Application\Api;

/**
 * Possible business use cases for equipment manufacturers
 */
enum ManufacturerUseCase: string
{
    case REGISTER = 'equipmentRegister.manufacturer.register';
    case RENAME = 'equipmentRegister.manufacturer.rename';
    case DEACTIVATE = 'equipmentRegister.manufacturer.deactivate';
    case ACTIVATE = 'equipmentRegister.manufacturer.activate';
    case LIST = 'equipmentRegister.manufacturer.list';
}