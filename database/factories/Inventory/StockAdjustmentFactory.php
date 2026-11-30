<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\Product;
use App\Models\Inventory\StockAdjustment;
use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockAdjustmentFactory extends Factory
{
    protected $model = StockAdjustment::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'warehouse_id' => Warehouse::factory(),
            'quantity' => fake()->numberBetween(1, 100),
            'adjustment_type' => fake()->randomElement(['add', 'reduce']),
            'reason' => fake()->randomElement(['damage', 'loss', 'correction', 'expired', 'other']),
            'notes' => fake()->optional()->sentence(),
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    public function add(): static
    {
        return $this->state(fn (array $attributes) => [
            'adjustment_type' => 'add',
        ]);
    }

    public function reduce(): static
    {
        return $this->state(fn (array $attributes) => [
            'adjustment_type' => 'reduce',
        ]);
    }
}
