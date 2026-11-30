<?php

namespace Database\Factories\Sales;

use App\Models\Inventory\Warehouse;
use App\Models\Sales\Customer;
use App\Models\Sales\SalesOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sales\SalesOrder>
 */
class SalesOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => fake()->unique()->numerify('SO-####'),
            'customer_id' => Customer::factory(),
            'warehouse_id' => Warehouse::factory(),
            'order_date' => fake()->date(),
            'delivery_date' => fake()->dateTimeBetween('now', '+1 month'),
            'status' => SalesOrder::STATUS_DRAFT,
            'payment_status' => 'unpaid',
            'subtotal' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_cost' => 0,
            'total' => 0,
            'created_by' => \App\Models\User::factory(),
        ];
    }
}
