<?php

use App\EquipmentRegister\Manufacturer\Presentation\ActivateManufacturerController;
use App\EquipmentRegister\Manufacturer\Presentation\DeactivateManufacturerController;
use App\EquipmentRegister\Manufacturer\Presentation\ListManufacturersController;
use App\EquipmentRegister\Manufacturer\Presentation\RegisterManufacturerController;
use App\EquipmentRegister\Manufacturer\Presentation\RenameManufacturerController;
use Illuminate\Support\Facades\Route;

Route::get('/', ListManufacturersController::class);
Route::post('/', RegisterManufacturerController::class);
Route::patch('{id}', RenameManufacturerController::class)->whereUuid('id');
Route::patch('{id}/deactivate', DeactivateManufacturerController::class)->whereUuid('id');
Route::patch('{id}/activate', ActivateManufacturerController::class)->whereUuid('id');