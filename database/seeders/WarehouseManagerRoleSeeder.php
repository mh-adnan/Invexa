<?php

namespace Database\Seeders;

use App\Constants\Permissions;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class WarehouseManagerRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create the Warehouse Manager Role
        $role = Role::firstOrCreate(
            ['slug' => 'warehouse-manager'],
            [
                'name' => 'Warehouse Manager',
                'description' => 'Manages inventory, stock transfers, adjustments, and incoming goods.',
            ]
        );

        // 2. Define the permissions this role should have
        $permissionNames = [
            Permissions::DASHBOARD_VIEW,

            // Catalog
            Permissions::PRODUCTS_view,
            Permissions::CATEGORIES_VIEW,
            Permissions::UNITS_VIEW,

            // Inventory
            Permissions::WAREHOUSES_VIEW,
            Permissions::STOCK_VIEW,
            Permissions::TRANSFERS_VIEW,
            Permissions::ADJUSTMENTS_VIEW,
            Permissions::BATCHES_VIEW,
            Permissions::SERIALS_VIEW,

            // Purchase (Only Receives)
            Permissions::PURCHASE_RECEIVES_VIEW,

            // Sales
            Permissions::CUSTOMERS_VIEW,
            Permissions::SALES_ORDERS_VIEW,
            Permissions::SALES_INVOICES_VIEW,

            // Reports
            Permissions::REPORT_STOCK_STATUS,
            Permissions::REPORT_MOVEMENTS,
            Permissions::REPORT_EXPIRY,
            Permissions::REPORT_LOW_STOCK,
        ];

        // 3. Get Permission IDs
        $permissionIds = Permission::whereIn('name', $permissionNames)->pluck('id')->toArray();

        // 4. Sync Permissions
        $role->permissions()->sync($permissionIds);

        $this->command->info('Warehouse Manager role created and permissions assigned.');
    }
}
