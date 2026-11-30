<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\UnitOfMeasurement;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnitOfMeasurementFactory extends Factory
{
    protected $model = UnitOfMeasurement::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Piece', 'Kilogram', 'Gram', 'Liter', 'Milliliter', 'Box', 'Carton', 'Pack', 'Dozen', 'Meter']),
            'short_name' => fake()->unique()->randomElement(['pcs', 'kg', 'g', 'L', 'ml', 'box', 'ctn', 'pk', 'dz', 'm']),
            'is_base_unit' => false,
            'status' => true,
        ];
    }

    public function baseUnit(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_base_unit' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }
}
