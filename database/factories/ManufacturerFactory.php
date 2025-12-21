<?php

namespace Database\Factories;

use App\EquipmentRegister\Manufacturer\Domain\ValueObject\ManufacturerStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Ramsey\Uuid\Uuid;

/**
 * Factory for equipment register manufacturers
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\EquipmentRegister\Manufacturer\Domain\Manufacturer>
 */
class ManufacturerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Uuid::uuid4()->toString(),
            'name' => fake()->unique()->numerify('Manufacturer-#####'),
            'status' => ManufacturerStatus::ACTIVE->value,
        ];
    }

    /**
     * Get an active manufacturer
     * @return ManufacturerFactory
     */
    public function active(): static
    {
        return $this->state(fn() => [
            'status' => ManufacturerStatus::ACTIVE->value,
        ]);
    }

    /**
     * Get an inactive manufacturer
     * @return ManufacturerFactory
     */
    public function inactive(): static
    {
        return $this->state(fn() => [
            'status' => ManufacturerStatus::INACTIVE->value,
        ]);
    }
}
