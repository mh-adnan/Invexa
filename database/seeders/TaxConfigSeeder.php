<?php

namespace Database\Seeders;

use App\Models\Inventory\TaxConfig;
use Illuminate\Database\Seeder;

class TaxConfigSeeder extends Seeder
{
    public function run(): void
    {
        $taxes = [
            ['name' => 'No Tax', 'rate' => 0, 'is_inclusive' => false],
            ['name' => 'VAT 5%', 'rate' => 5, 'is_inclusive' => false],
            ['name' => 'VAT 10%', 'rate' => 10, 'is_inclusive' => false],
            ['name' => 'VAT 15%', 'rate' => 15, 'is_inclusive' => false],
            ['name' => 'GST 18%', 'rate' => 18, 'is_inclusive' => false],
            ['name' => 'Standard 20%', 'rate' => 20, 'is_inclusive' => false],
        ];

        foreach ($taxes as $tax) {
            TaxConfig::create(array_merge($tax, ['status' => true]));
        }
    }
}
