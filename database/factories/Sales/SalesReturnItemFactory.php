<?php

namespace Database\Factories\Sales;

use App\Models\Sales\SalesOrderItem;
use App\Models\Sales\SalesReturn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sales\SalesReturnItem>
 */
class SalesReturnItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sales_return_id' => SalesReturn::factory(),
            'sales_order_item_id' => SalesOrderItem::factory(),
            'quantity' => fake()->numberBetween(1, 5),
            'restock_quantity' => 0,
            'condition' => 'good',
        ];
    }
}
