<?php
namespace App\EquipmentRegister\Manufacturer\Domain\Resource;

/**
 * This is enum for resources deciding what user can do with manufacturers
 */
enum ManufacturerResource: string
{
    case VIEW = 'view';
    case MANAGE = 'manage';
}
