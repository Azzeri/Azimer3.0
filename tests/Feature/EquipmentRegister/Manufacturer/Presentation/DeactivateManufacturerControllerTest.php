<?php
namespace Tests\Feature\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Resource\ManufacturerResource;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use App\Security\User\Domain\User;
use Tests\Samples\UserSamples;

it(
    'returns 401 response when user is unauthenticated',
    function () {
        // Arrange && Act
        $response = $this->patchJson('/api/manufacturers/' . fake()->uuid() . '/deactivate', data: []);

        // Assert
        $response->assertUnauthorized()
            ->assertExactJson($this::standardUnauthenticatedResponseJson());
    }
);

it(
    'returns 403 response when user is unauthorized',
    function () {
        // Arrange
        $user = User::factory()->create();
        $manufacturer = Manufacturer::factory()->create();

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . $manufacturer->id . '/deactivate', data: []);


        // Assert
        $response->assertForbidden()
            ->assertExactJson(
                $this::standardApiExceptionResponseJson(
                    "User not authorized to deactivate manufacturers."
                )
            );
    }
);

it(
    'returns 404 status when the requested manufacturer ID is invalid',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/99/deactivate', data: []);


        // Assert
        $response->assertNotFound()
            ->assertExactJson($this::standardHttpNotFoundResponseJson());
    }
);

it(
    'returns 404 status when the requested manufacturer was not found',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . fake()->uuid() . '/deactivate');

        // Assert
        $response->assertNotFound()
            ->assertExactJson($this::standardResourceNotFoundResponseJson());
    }
);

it(

    'returns 422 status when the requested manufacturer is already inactive',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);
        $manufacturer = Manufacturer::factory()->inactive()->create();

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . $manufacturer->id . '/deactivate');

        // Assert
        $response->assertUnprocessable()
            ->assertExactJson(
                $this::standardApiExceptionResponseJson(
                    "Manufacturer is already inactive."
                )
            );
    }
);

it(
    'deactivates an existing active manufacturer when user is authorized',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);
        $manufacturer = Manufacturer::factory()->active()->create();

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . $manufacturer->id . '/deactivate');

        // Assert
        $response->assertOk()
            ->assertExactJson($this::standardOkResponseJson());

        $this->assertDatabaseHas('manufacturers', [
            'id' => $manufacturer->id,
            'name' => $manufacturer->name,
            'status' => ManufacturerStatus::INACTIVE->value,
        ]);
    }
);
