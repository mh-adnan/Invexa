<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\OpeningStock;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

class OpeningStockFactory extends Factory
{
    protected $model = OpeningStock::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'warehouse_id' => Warehouse::factory(),
            'quantity' => fake()->numberBetween(10, 1000),
            'cost_price' => fake()->randomFloat(2, 10, 500),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
