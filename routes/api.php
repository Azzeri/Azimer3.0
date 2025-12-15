<?php

use App\EquipmentRegister\Manufacturer\Presentation\ManufacturerController;
use App\Security\Presentation\AuthenticateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// @TODO - split into different routes providers
Route::controller(AuthenticateController::class)->group(function () {
    Route::post('register', 'register')->name('register');
    Route::post('login', 'login')->name('login');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('manufacturers')->group(function () {
    Route::get('/', [ManufacturerController::class, 'list']);
    Route::post('/', [ManufacturerController::class, 'register']);
    Route::patch('{id}', [ManufacturerController::class, 'rename']);
    Route::patch('{id}/deactivate', [ManufacturerController::class, 'deactivate']);
    Route::patch('{id}/activate', [ManufacturerController::class, 'activate']);
});