<?php

namespace Database\Seeders;

use App\Models\Sales\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        if (Customer::count() > 0) {
            return;
        }

        Customer::factory()->count(10)->create();
    }
}
