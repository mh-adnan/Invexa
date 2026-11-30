<?php

use App\Models\Inventory\StockTransfer;
use App\Models\Inventory\Warehouse;
use App\Models\User;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Setup Permission and Role
    $this->permission = Permission::firstOrCreate(['name' => \App\Constants\Permissions::TRANSFERS_VIEW]);
    $role = Role::create(['name' => 'Manager', 'slug' => 'manager']);
    $role->permissions()->attach($this->permission);

    // Setup Managers
    $this->managerA = User::factory()->create(['type' => \App\Enums\UserType::ADMIN]);
    $this->managerA->roles()->attach($role);

    $this->managerB = User::factory()->create(['type' => \App\Enums\UserType::ADMIN]);
    $this->managerB->roles()->attach($role);

    $this->superAdmin = User::factory()->create(['type' => \App\Enums\UserType::SUPER_ADMIN]);

    // Setup Warehouses
    $this->warehouseA = Warehouse::factory()->create(['manager_id' => $this->managerA->id, 'status' => true]);
    $this->warehouseB = Warehouse::factory()->create(['manager_id' => $this->managerB->id, 'status' => true]);
});

test('manager of source warehouse can approve and ship transfer', function () {
    $transfer = StockTransfer::create([
        'transfer_number' => 'TRF-001',
        'source_warehouse_id' => $this->warehouseA->id,
        'destination_warehouse_id' => $this->warehouseB->id,
        'transfer_date' => now(),
        'status' => StockTransfer::STATUS_DRAFT,
        'created_by' => $this->managerB->id, // Created by anyone with permission
    ]);

    // Manager A (Source Manager) attempts to approve
    $this->actingAs($this->managerA)
        ->post(route('admin.inventory.transfers.approve', $transfer))
        ->assertRedirect();

    expect($transfer->fresh()->status)->toBe(StockTransfer::STATUS_PENDING);

    // Manager A (Source Manager) attempts to ship
    $this->actingAs($this->managerA)
        ->post(route('admin.inventory.transfers.ship', $transfer))
        ->assertRedirect();

    expect($transfer->fresh()->status)->toBe(StockTransfer::STATUS_IN_TRANSIT);
});

test('manager OF OTHER warehouse cannot approve or ship transfer', function () {
    $transfer = StockTransfer::create([
        'transfer_number' => 'TRF-002',
        'source_warehouse_id' => $this->warehouseA->id,
        'destination_warehouse_id' => $this->warehouseB->id,
        'transfer_date' => now(),
        'status' => StockTransfer::STATUS_DRAFT,
        'created_by' => $this->managerA->id,
    ]);

    // Manager B (Destination Manager) attempts to approve (Should fail SoD)
    $this->actingAs($this->managerB)
        ->post(route('admin.inventory.transfers.approve', $transfer))
        ->assertForbidden();

    $transfer->update(['status' => StockTransfer::STATUS_PENDING]);

    // Manager B (Destination Manager) attempts to ship (Should fail SoD)
    $this->actingAs($this->managerB)
        ->post(route('admin.inventory.transfers.ship', $transfer))
        ->assertForbidden();
});

test('manager of destination warehouse can receive transfer', function () {
    $transfer = StockTransfer::create([
        'transfer_number' => 'TRF-003',
        'source_warehouse_id' => $this->warehouseA->id,
        'destination_warehouse_id' => $this->warehouseB->id,
        'transfer_date' => now(),
        'status' => StockTransfer::STATUS_IN_TRANSIT,
        'created_by' => $this->managerA->id,
    ]);

    // Manager B (Destination Manager) attempts to receive
    $this->actingAs($this->managerB)
        ->post(route('admin.inventory.transfers.receive', $transfer), [
            'items' => [] // Just testing authorization here
        ])
        ->assertRedirect();
});

test('manager of source warehouse cannot receive transfer', function () {
    $transfer = StockTransfer::create([
        'transfer_number' => 'TRF-004',
        'source_warehouse_id' => $this->warehouseA->id,
        'destination_warehouse_id' => $this->warehouseB->id,
        'transfer_date' => now(),
        'status' => StockTransfer::STATUS_IN_TRANSIT,
        'created_by' => $this->managerA->id,
    ]);

    // Manager A (Source Manager) attempts to receive (Should fail SoD)
    $this->actingAs($this->managerA)
        ->post(route('admin.inventory.transfers.receive', $transfer), [
            'items' => []
        ])
        ->assertForbidden();
});

test('super admin can do everything regardless of warehouse', function () {
    $transfer = StockTransfer::create([
        'transfer_number' => 'TRF-005',
        'source_warehouse_id' => $this->warehouseA->id,
        'destination_warehouse_id' => $this->warehouseB->id,
        'transfer_date' => now(),
        'status' => StockTransfer::STATUS_DRAFT,
        'created_by' => $this->managerA->id,
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('admin.inventory.transfers.approve', $transfer))
        ->assertRedirect();

    $this->actingAs($this->superAdmin)
        ->post(route('admin.inventory.transfers.ship', $transfer))
        ->assertRedirect();

    $this->actingAs($this->superAdmin)
        ->post(route('admin.inventory.transfers.receive', $transfer), ['items' => []])
        ->assertRedirect();
});
