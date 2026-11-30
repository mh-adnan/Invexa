<?php

namespace Database\Seeders;

use App\Models\Purchase\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        // Check if suppliers already exist to avoid duplication if run multiple times
        if (Supplier::count() > 0) {
            return;
        }

        Supplier::factory()->count(10)->create();
    }
}
