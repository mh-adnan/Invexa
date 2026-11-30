<?php

namespace Database\Seeders;

use App\Constants\Permissions;
use App\Models\Inventory\Warehouse;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WarehouseManagerSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Warehouse Manager Role
        $role = Role::firstOrCreate(
            ['name' => 'Warehouse Manager'],
            ['slug' => 'warehouse-manager', 'description' => 'Manages specific warehouse operations']
        );

        // 2. Define Permissions for Warehouse Manager
        $allowedSections = [
            Permissions::SECTION_INVENTORY,
            Permissions::SECTION_SALES,
            Permissions::SECTION_PURCHASE,
            Permissions::SECTION_REPORTS,
            Permissions::SECTION_SYSTEM, // Dashboard and Catalog
        ];

        $permissionNames = [];
        $allPermissions = Permissions::getAll();

        foreach ($allowedSections as $section) {
            if (isset($allPermissions[$section]['sub_modules'])) {
                foreach ($allPermissions[$section]['sub_modules'] as $key => $module) {
                    $permissionNames[] = $key;
                }
            }
        }

        // Add specific module permissions if entire sections aren't perfect fit,
        // but looking at Constants, sections map well.
        // Except maybe exclude some specific system/business ones if they were in those sections.
        // But SECTION_SYSTEM only has Dashboard and Catalog stuff? No, Catalog is separate.
        // SECTION_SYSTEM has Dashboard, Products, Categories, Units, Tax Config.
        // Wait, Products/Categories etc are under SECTION_SYSTEM in the file structure?
        // Let's re-read the file content I saw.

        /*
        SECTION_SYSTEM sub_modules:
        - DASHBOARD_VIEW
        - PRODUCTS_view (Wait, this is Catalog logic but placed in System in array? No, checking lines 63-94)
          Lines 63+: SECTION_SYSTEM key has sub_modules: DASHBOARD_VIEW, PRODUCTS_view, CATEGORIES_VIEW, UNITS_VIEW, TAX_CONFIG_VIEW.
          Ah, in the `getAll` array structure, it seems they grouped them under SECTION_SYSTEM?
          Actually looking at lines 24: SECTION_CATALOG is defined but not used in the `getAll` array keys?
          Wait, line 63 starts `self::SECTION_SYSTEM => [...]`.
          Then line 96 starts `self::SECTION_INVENTORY => [...]`.
          Where is `SECTION_CATALOG` used in the array?
          Line 24 defines constant SECTION_CATALOG.
          But in `getAll()`, keys are used.
          Line 63: SECTION_SYSTEM.
          Line 96: SECTION_INVENTORY.
          Line 132: SECTION_PURCHASE.
          Line 153: SECTION_SALES.
          Line 174: SECTION_REPORTS.
          Line 200: SECTION_ACCOUNT.
          Line 218: SECTION_BUSINESS.

          It seems `SECTION_CATALOG` constant exists but might not be used as a top-level key in `getAll`?
          Let me check lines 73-92. `PRODUCTS_view`, `CATEGORIES_VIEW` etc are under `SECTION_SYSTEM`.
          So `SECTION_SYSTEM` includes Catalog items in this config.
          So giving `Permissions::SECTION_SYSTEM` gives access to Dashboard + Products + Categories + Units + Tax.
          That is perfect for a Warehouse Manager.
        */

        $permissionIds = Permission::whereIn('name', $permissionNames)->pluck('id')->toArray();
        $role->permissions()->sync($permissionIds);

        $this->command->info('Warehouse Manager role updated with permissions.');

        // 3. Assign Managers to Warehouses
        $warehouses = Warehouse::all();

        foreach ($warehouses as $warehouse) {
            if ($warehouse->manager_id) {
                continue;
            }

            // Create Manager User
            // Determine explicit email based on warehouse name
            $slug = Str::slug($warehouse->name);
            $email = "manager.{$slug}@inventory-ai.com"; // Default fallback
            if ($warehouse->name === 'Main Warehouse') {
                $email = 'main-warehouse@manager.com';
            } elseif ($warehouse->name === 'Secondary Warehouse') {
                $email = 'secondary-warehouse@manager.com';
            }

            $manager = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => "Manager {$warehouse->name}",
                    'password' => Hash::make('12345678'), // Updated to requested password
                    'type' => \App\Enums\UserType::ADMIN, // Managers are admins restricted by role
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            // Ensure Admin Profile exists (required for admin type)
            if (!$manager->adminProfile) {
                $manager->adminProfile()->create();
            }

            // Assign Role
            if (!$manager->hasRole('Warehouse Manager')) {
                $manager->roles()->attach($role->id);
            }

            // Assign to Warehouse
            $warehouse->update(['manager_id' => $manager->id]);

            $this->command->info("Assigned {$manager->name} to {$warehouse->name}");
        }
    }
}
