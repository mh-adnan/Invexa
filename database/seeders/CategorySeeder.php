<?php

namespace Database\Seeders;

use App\Models\Inventory\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'children' => ['Mobile Phones', 'Laptops', 'Electronic Accessories', 'Cameras']],
            ['name' => 'Clothing', 'children' => ['Mens Wear', 'Womens Wear', 'Kids Wear', 'Fashion Accessories']],
            ['name' => 'Food & Beverages', 'children' => ['Snacks', 'Beverages', 'Dairy Products', 'Frozen Foods']],
            ['name' => 'Home & Garden', 'children' => ['Furniture', 'Home Decor', 'Tools', 'Garden Supplies']],
            ['name' => 'Health & Beauty', 'children' => ['Medicines', 'Cosmetics', 'Personal Care']],
        ];

        foreach ($categories as $categoryData) {
            $parent = Category::create([
                'name' => $categoryData['name'],
                'slug' => Str::slug($categoryData['name']),
                'status' => true,
            ]);

            foreach ($categoryData['children'] as $index => $childName) {
                Category::create([
                    'name' => $childName,
                    'slug' => Str::slug($childName),
                    'parent_id' => $parent->id,
                    'status' => true,
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
