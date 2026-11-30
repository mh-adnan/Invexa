<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\TaxConfig;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaxConfigFactory extends Factory
{
    protected $model = TaxConfig::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Standard VAT', 'Reduced VAT', 'Zero Rate', 'Exempt', 'GST', 'Sales Tax']),
            'rate' => fake()->randomElement([0, 5, 7.5, 10, 12, 15, 18, 20]),
            'is_inclusive' => fake()->boolean(30),
            'status' => true,
        ];
    }

    public function inclusive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_inclusive' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }
}
