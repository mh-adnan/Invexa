<?php

use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    \Illuminate\Support\Facades\Gate::define(\App\Constants\Permissions::ACCESS_INVENTORY, fn () => true);
});

test('admin can view warehouses index', function () {
    Warehouse::factory()->count(3)->create();

    $response = $this->actingAs($this->admin)
        ->get(route('admin.inventory.warehouses.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/Inventory/Warehouses/Index')
        ->has('warehouses.data', 3)
    );
});

test('admin can create a warehouse', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.warehouses.store'), [
            'name' => 'Main Warehouse',
            'city' => 'New York',
            'country' => 'USA',
            'status' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('warehouses', ['name' => 'Main Warehouse']);
});

test('warehouse code is auto-generated', function () {
    $warehouse = Warehouse::factory()->create(['name' => 'Test Warehouse']);

    expect($warehouse->code)->not->toBeNull();
    expect($warehouse->code)->toStartWith('WH-');
});

test('admin can update a warehouse', function () {
    $warehouse = Warehouse::factory()->create(['name' => 'Old Name']);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.inventory.warehouses.update', $warehouse), [
            'name' => 'New Name',
            'status' => true,
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('warehouses', ['id' => $warehouse->id, 'name' => 'New Name']);
});

test('admin can delete a non-default warehouse', function () {
    $warehouse = Warehouse::factory()->create(['is_default' => false]);

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.inventory.warehouses.destroy', $warehouse));

    $response->assertRedirect();
    $this->assertSoftDeleted('warehouses', ['id' => $warehouse->id]);
});

test('only one warehouse can be default', function () {
    $warehouse1 = Warehouse::factory()->create(['is_default' => true]);
    $warehouse2 = Warehouse::factory()->create(['is_default' => true]);

    $warehouse1->refresh();

    // After creating second default, first should be non-default
    expect($warehouse1->is_default)->toBeFalse();
    expect($warehouse2->is_default)->toBeTrue();
});

test('admin can set warehouse as default', function () {
    $warehouse = Warehouse::factory()->create(['is_default' => false]);

    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.warehouses.default', $warehouse));

    $response->assertRedirect();
    $warehouse->refresh();
    expect($warehouse->is_default)->toBeTrue();
});

test('warehouse name is required', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.warehouses.store'), [
            'name' => '',
        ]);

    $response->assertSessionHasErrors('name');
});

test('warehouse has manager relationship', function () {
    $manager = User::factory()->create();
    $warehouse = Warehouse::factory()->create(['manager_id' => $manager->id]);

    expect($warehouse->manager->id)->toBe($manager->id);
});

test('active scope filters inactive warehouses', function () {
    Warehouse::factory()->create(['status' => true]);
    Warehouse::factory()->create(['status' => false]);

    expect(Warehouse::active()->count())->toBe(1);
});

test('warehouse has locations relationship', function () {
    $warehouse = Warehouse::factory()->create();

    expect($warehouse->locations)->toBeEmpty();
});
