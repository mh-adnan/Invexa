<?php

namespace Database\Seeders;

use App\Models\Inventory\Category;
use App\Models\Inventory\Product;
use App\Models\Inventory\TaxConfig;
use App\Models\Inventory\UnitOfMeasurement;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $unit = UnitOfMeasurement::where('short_name', 'pcs')->first();
        $tax = TaxConfig::where('rate', 10)->first();

        // Ensure categories exist
        $electronicCategory = Category::firstOrCreate(['name' => 'Electronics'], ['slug' => 'electronics', 'status' => true]);
        $clothingCategory = Category::firstOrCreate(['name' => 'Clothing'], ['slug' => 'clothing', 'status' => true]);
        $homeCategory = Category::firstOrCreate(['name' => 'Home & Garden'], ['slug' => 'home-garden', 'status' => true]);

        if (! $unit || ! $tax) {
            return;
        }

        $products = [
            'Electronics' => [
                ['name' => 'iPhone 15 Pro', 'cost' => 999, 'price' => 1199],
                ['name' => 'Samsung Galaxy S24', 'cost' => 899, 'price' => 1099],
                ['name' => 'MacBook Air M2', 'cost' => 1099, 'price' => 1299],
                ['name' => 'Sony WH-1000XM5', 'cost' => 299, 'price' => 399],
                ['name' => 'Dell XPS 13', 'cost' => 1199, 'price' => 1399],
            ],
            'Clothing' => [
                ['name' => 'Classic White T-Shirt', 'cost' => 10, 'price' => 25],
                ['name' => 'Levi\'s 501 Jeans', 'cost' => 40, 'price' => 80],
                ['name' => 'Nike Air Monarch', 'cost' => 50, 'price' => 90],
                ['name' => 'Adidas Hoodie', 'cost' => 35, 'price' => 75],
                ['name' => 'Formal Shirt', 'cost' => 25, 'price' => 55],
            ],
            'Home & Garden' => [
                ['name' => 'Ergonomic Office Chair', 'cost' => 150, 'price' => 299],
                ['name' => 'Study Desk', 'cost' => 100, 'price' => 199],
                ['name' => 'LED Desk Lamp', 'cost' => 20, 'price' => 45],
                ['name' => 'Succulent Plant Set', 'cost' => 15, 'price' => 35],
                ['name' => 'Outdoor Patio Set', 'cost' => 400, 'price' => 799],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();
            if (!$category) continue;

            foreach ($items as $item) {
                Product::factory()->create([
                    'name' => $item['name'],
                    'slug' => \Illuminate\Support\Str::slug($item['name']),
                    'cost_price' => $item['cost'],
                    'selling_price' => $item['price'],
                    'category_id' => $category->id,
                    'unit_id' => $unit->id,
                    'tax_id' => $tax->id,
                ]);
            }
        }
    }
}
