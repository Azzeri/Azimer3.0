<?php
namespace Tests\Feature\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Domain\Manufacturer;
use App\EquipmentRegister\Manufacturer\Domain\Resource\ManufacturerResource;
use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use App\Security\User\Domain\User;
use Str;
use Tests\Samples\UserSamples;

it(
    'returns 401 response when user is unauthenticated',
    function () {
        // Arrange && Act
        $response = $this->patchJson('/api/manufacturers/' . fake()->uuid(), data: []);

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
        $body = [
            'name' => 'new test manufacturer name'
        ];

        $manufacturer = Manufacturer::factory()->create();

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . $manufacturer->id, $body);

        // Assert
        $response->assertForbidden()
            ->assertExactJson(
                $this::standardApiExceptionResponseJson(
                    "User not authorized to rename manufacturers."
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
            ->patchJson('/api/manufacturers/99', []);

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
        $body = [
            'name' => 'new test manufacturer name'
        ];

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . fake()->uuid(), $body);

        // Assert
        $response->assertNotFound()
            ->assertExactJson($this::standardResourceNotFoundResponseJson());
    }
);

it(
    'returns 422 status when the requested name is invalid',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);
        $body = [
            'name' => Str::random(350) // too long name
        ];

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . fake()->uuid(), $body);

        // Assert
        $response->assertUnprocessable()
            ->assertExactJson(
                $this::standardApiExceptionResponseJson("Value must be at most 255 characters")
            );
    }
);

it(
    'returns 422 status when the requested name is not a string',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);
        $body = [
            'name' => 1234
        ];

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . fake()->uuid(), $body);

        // Assert
        $response->assertUnprocessable()
            ->assertJsonFragment([
                'name' => ['The name field must be a string.'],
            ]);
    }
);

it(
    'renames an existing manufacturer when user is authorized and data is valid',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::MANAGE->value]);
        $body = [
            'name' => 'new test manufacturer name'
        ];

        $manufacturer = Manufacturer::factory()->create();

        // Act
        $response = $this->actingAs($user)
            ->patchJson('/api/manufacturers/' . $manufacturer->id, $body);

        // Assert
        $response->assertOk()
            ->assertExactJson($this::standardOkResponseJson());

        $this->assertDatabaseHas('manufacturers', [
            'id' => $manufacturer->id,
            'name' => $body['name'],
            'status' => ManufacturerStatus::ACTIVE->value,
        ]);
    }
);
