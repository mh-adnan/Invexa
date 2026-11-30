<?php

namespace Database\Seeders;

use App\Models\Inventory\UnitOfMeasurement;
use Illuminate\Database\Seeder;

class UnitOfMeasurementSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Piece', 'short_name' => 'pcs', 'is_base_unit' => true],
            ['name' => 'Kilogram', 'short_name' => 'kg', 'is_base_unit' => true],
            ['name' => 'Gram', 'short_name' => 'g', 'is_base_unit' => false],
            ['name' => 'Liter', 'short_name' => 'L', 'is_base_unit' => true],
            ['name' => 'Milliliter', 'short_name' => 'ml', 'is_base_unit' => false],
            ['name' => 'Box', 'short_name' => 'box', 'is_base_unit' => false],
            ['name' => 'Carton', 'short_name' => 'ctn', 'is_base_unit' => false],
            ['name' => 'Pack', 'short_name' => 'pk', 'is_base_unit' => false],
            ['name' => 'Dozen', 'short_name' => 'dz', 'is_base_unit' => false],
            ['name' => 'Meter', 'short_name' => 'm', 'is_base_unit' => true],
        ];

        foreach ($units as $unit) {
            UnitOfMeasurement::create(array_merge($unit, ['status' => true]));
        }
    }
}
