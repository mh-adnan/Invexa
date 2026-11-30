<?php

namespace Database\Seeders;

use App\Models\Inventory\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            [
                'name' => 'Main Warehouse',
                'address' => '123 Main Street',
                'city' => 'Dhaka',
                'country' => 'Bangladesh',
                'phone' => '+880-1234567890',
                'email' => 'main@warehouse.com',
                'is_default' => true,
            ],
            [
                'name' => 'Secondary Warehouse',
                'address' => '456 Secondary Road',
                'city' => 'Chittagong',
                'country' => 'Bangladesh',
                'phone' => '+880-0987654321',
                'email' => 'secondary@warehouse.com',
                'is_default' => false,
            ],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::create(array_merge($warehouse, ['status' => true]));
        }
    }
}
