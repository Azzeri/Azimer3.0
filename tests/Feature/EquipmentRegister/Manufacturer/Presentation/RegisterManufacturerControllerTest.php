<?php
namespace Tests\Feature\EquipmentRegister\Manufacturer\Presentation;

use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use App\Models\User;
use Str;

it(
    'returns 403 response when user is unauthorized',
    function () {
        // Arrange && Act && Assert
        $this->markTestSkipped('To be implemented later...');
    }
);

it(
    'returns 401 response when user is unauthenticated',
    function () {
        // Arrange && Act
        $response = $this->postJson('/api/manufacturers/', data: []);

        // Assert
        $response->assertUnauthorized()
            ->assertExactJson($this::standardUnauthenticatedResponseJson());
    }
);

it(
    'returns 422 status when the requested name is invalid',
    function () {
        // Arrange
        $user = User::factory()->create();
        $body = [
            'name' => Str::random(350) // too long name
        ];

        // Act
        $response = $this->actingAs($user)
            ->postJson('/api/manufacturers/', $body);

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
        $user = User::factory()->create();
        $body = [
            'name' => 1234
        ];

        // Act
        $response = $this->actingAs($user)
            ->postJson('/api/manufacturers/', $body);

        // Assert
        $response->assertUnprocessable()
            ->assertJsonFragment([
                'name' => ['The name field must be a string.'],
            ]);
    }
);

it(
    'registers a new manufacturer when user is authorized',
    function () {
        // Arrange
        $user = User::factory()->create();
        $body = [
            'name' => 'new test manufacturer'
        ];

        // Act
        $response = $this->actingAs($user)->postJson('/api/manufacturers', $body);

        // Assert
        $response->assertCreated()
            ->assertExactJson($this::standardOkResponseJson());

        $this->assertDatabaseHas('manufacturers', [
            'name' => 'new test manufacturer',
            'status' => ManufacturerStatus::ACTIVE->value,
        ]);
    }
);
