<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\Category;
use App\Models\Inventory\Product;
use App\Models\Inventory\TaxConfig;
use App\Models\Inventory\UnitOfMeasurement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $costPrice = fake()->randomFloat(2, 10, 500);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'sku' => null, // Auto-generated
            'barcode' => fake()->optional(0.7)->ean13(),
            'description' => fake()->optional()->paragraph(),
            'notes' => fake()->optional(0.3)->sentence(),
            'category_id' => Category::factory(),
            'unit_id' => UnitOfMeasurement::factory(),
            'tax_id' => TaxConfig::factory(),
            'cost_price' => $costPrice,
            'selling_price' => $costPrice * fake()->randomFloat(2, 1.1, 2.0),
            'is_tax_inclusive' => fake()->boolean(30),
            'min_stock_level' => fake()->numberBetween(5, 20),
            'reorder_level' => fake()->numberBetween(10, 50),
            'track_batch' => fake()->boolean(40),
            'track_serial' => fake()->boolean(20),
            'track_expiry' => fake()->boolean(30),
            'status' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }

    public function withBatchTracking(): static
    {
        return $this->state(fn (array $attributes) => [
            'track_batch' => true,
            'track_expiry' => true,
        ]);
    }

    public function withSerialTracking(): static
    {
        return $this->state(fn (array $attributes) => [
            'track_serial' => true,
        ]);
    }

    public function forCategory(Category $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $category->id,
        ]);
    }
}
