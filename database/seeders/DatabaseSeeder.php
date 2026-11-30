<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Copy seeding assets to the public storage path
        $assetsPath = database_path('seeders/assets');
        $storagePath = storage_path('app/public');

        if (\Illuminate\Support\Facades\File::exists($assetsPath)) {
            if (!\Illuminate\Support\Facades\File::isDirectory($storagePath)) {
                \Illuminate\Support\Facades\File::makeDirectory($storagePath, 0755, true);
            }
            \Illuminate\Support\Facades\File::copyDirectory($assetsPath, $storagePath);
        }

        $this->call([
            RoleSeeder::class ,
            AdminUserSeeder::class ,
            CategorySeeder::class ,
            UnitOfMeasurementSeeder::class ,
            TaxConfigSeeder::class ,
            WarehouseSeeder::class ,
            WarehouseManagerSeeder::class ,
            BusinessSettingSeeder::class ,
            LegalPagesSeeder::class ,
            ProductSeeder::class ,
            SupplierSeeder::class ,
            CustomerSeeder::class ,
            PurchaseOrderSeeder::class ,
            SalesOrderSeeder::class ,
            StockSeeder::class ,
        ]);

    // User::factory(10)->create();
    }
}