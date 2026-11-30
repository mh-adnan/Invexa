<?php

namespace Database\Factories\Sales;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sales\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'code' => fake()->unique()->numerify('CUST-####'),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'customer_type' => fake()->randomElement(['retail', 'wholesale', 'distributor']),
            'status' => 'active',
            'current_balance' => 0,
            'credit_limit' => fake()->randomFloat(2, 1000, 10000),
            'payment_terms' => 30,
        ];
    }
}
