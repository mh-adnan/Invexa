<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
                'type' => UserType::SUPER_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        if ($superAdmin->type !== UserType::SUPER_ADMIN) {
            $superAdmin->update(['type' => UserType::SUPER_ADMIN]);
        }

        if (! $superAdmin->adminProfile) {
            $superAdmin->adminProfile()->create();
        }

        // 2. Manager (Admin with Role)
        $managerRole = Role::where('slug', 'manager')->first();
        // 3. Manager Main Warehouse
        $managerMain = User::firstOrCreate(
            ['email' => 'main-warehouse@manager.com'],
            [
                'name' => 'Manager Main Warehouse',
                'password' => Hash::make('12345678'),
                'type' => UserType::ADMIN,
                'email_verified_at' => now(),
            ]
        );

        if ($managerMain->type !== UserType::ADMIN) {
            $managerMain->update(['type' => UserType::ADMIN]);
        }

        if (! $managerMain->adminProfile) {
            $managerMain->adminProfile()->create();
        }

        // 4. Manager Secondary Warehouse
        $managerSecondary = User::firstOrCreate(
            ['email' => 'secondary-warehouse@manager.com'],
            [
                'name' => 'Manager Secondary Warehouse',
                'password' => Hash::make('12345678'),
                'type' => UserType::ADMIN,
                'email_verified_at' => now(),
            ]
        );

        if ($managerSecondary->type !== UserType::ADMIN) {
            $managerSecondary->update(['type' => UserType::ADMIN]);
        }

        if (! $managerSecondary->adminProfile) {
            $managerSecondary->adminProfile()->create();
        }
    }
}
