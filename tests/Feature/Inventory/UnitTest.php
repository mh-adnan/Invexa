<?php

use App\Models\Inventory\UnitOfMeasurement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    \Illuminate\Support\Facades\Gate::define(\App\Constants\Permissions::ACCESS_INVENTORY, fn () => true);
});

test('admin can view units index', function () {
    UnitOfMeasurement::factory()->count(3)->create();

    $response = $this->actingAs($this->admin)
        ->get(route('admin.inventory.units.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/Inventory/Units/Index')
        ->has('units.data', 3)
    );
});

test('admin can create a unit', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.units.store'), [
            'name' => 'Kilogram',
            'short_name' => 'kg',
            'is_base_unit' => true,
            'status' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('unit_of_measurements', ['name' => 'Kilogram', 'short_name' => 'kg']);
});

test('admin can update a unit', function () {
    $unit = UnitOfMeasurement::factory()->create(['name' => 'Old Name', 'short_name' => 'old']);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.inventory.units.update', $unit), [
            'name' => 'New Name',
            'short_name' => 'new',
            'status' => true,
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('unit_of_measurements', ['id' => $unit->id, 'name' => 'New Name']);
});

test('admin can delete a unit', function () {
    $unit = UnitOfMeasurement::factory()->create();

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.inventory.units.destroy', $unit));

    $response->assertRedirect();
    $this->assertSoftDeleted('unit_of_measurements', ['id' => $unit->id]);
});

test('unit name and short_name are required', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.units.store'), [
            'name' => '',
            'short_name' => '',
        ]);

    $response->assertSessionHasErrors(['name', 'short_name']);
});

test('unit name must be unique', function () {
    UnitOfMeasurement::factory()->create(['name' => 'Kilogram', 'short_name' => 'kg']);

    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.units.store'), [
            'name' => 'Kilogram',
            'short_name' => 'kgs',
        ]);

    $response->assertSessionHasErrors('name');
});

test('active scope filters inactive units', function () {
    UnitOfMeasurement::factory()->create(['status' => true]);
    UnitOfMeasurement::factory()->create(['status' => false]);

    expect(UnitOfMeasurement::active()->count())->toBe(1);
});
