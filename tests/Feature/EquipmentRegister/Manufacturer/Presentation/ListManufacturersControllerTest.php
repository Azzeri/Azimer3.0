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
        $response = $this->getJson('/api/manufacturers/');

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

        // Act
        $response = $this->actingAs($user)->getJson('/api/manufacturers');

        // Assert
        $response->assertForbidden()
            ->assertExactJson(
                $this::standardApiExceptionResponseJson(
                    "User not authorized to view manufacturers."
                )
            );
    }
);

it(
    'returns manufacturers list via HTTP controller when user is authorized',
    function () {
        // Arrange
        $user = UserSamples::getUserWithResources([ManufacturerResource::VIEW->value]);

        $entry1 = Manufacturer::factory()->active()->create();
        $entry2 = Manufacturer::factory()->inactive()->create();

        // Act
        $response = $this->actingAs($user)->getJson('/api/manufacturers');

        // Assert
        $response->assertOk()
            ->assertExactJson([
                [
                    'id' => (string) $entry1->id,
                    'name' => $entry1->name,
                    'status' => ManufacturerStatus::ACTIVE->value,
                ],
                [
                    'id' => (string) $entry2->id,
                    'name' => $entry2->name,
                    'status' => ManufacturerStatus::INACTIVE->value,
                ],
            ]);
    }
);
