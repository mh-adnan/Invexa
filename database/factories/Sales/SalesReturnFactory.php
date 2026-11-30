<?php

namespace Database\Factories\Sales;

use App\Models\Inventory\Warehouse;
use App\Models\Sales\SalesOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sales\SalesReturn>
 */
class SalesReturnFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'return_number' => fake()->unique()->numerify('SR-####'),
            'sales_order_id' => SalesOrder::factory(),
            'warehouse_id' => Warehouse::factory(),
            'return_date' => fake()->date(),
            'status' => 'draft',
            'reason' => fake()->sentence(),
            'created_by' => 1,
        ];
    }
}
