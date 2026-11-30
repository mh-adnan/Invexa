<?php

use App\Models\Inventory\TaxConfig;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    \Illuminate\Support\Facades\Gate::define(\App\Constants\Permissions::ACCESS_INVENTORY, fn () => true);
});

test('admin can view tax configs index', function () {
    TaxConfig::factory()->count(3)->create();

    $response = $this->actingAs($this->admin)
        ->get(route('admin.inventory.tax-configs.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/Inventory/TaxConfigs/Index')
        ->has('taxConfigs.data', 3)
    );
});

test('admin can create a tax config', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.tax-configs.store'), [
            'name' => 'VAT',
            'rate' => 15,
            'is_inclusive' => false,
            'status' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('tax_configs', ['name' => 'VAT', 'rate' => 15]);
});

test('admin can update a tax config', function () {
    $tax = TaxConfig::factory()->create(['name' => 'Old Tax', 'rate' => 10]);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.inventory.tax-configs.update', $tax), [
            'name' => 'New Tax',
            'rate' => 20,
            'status' => true,
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('tax_configs', ['id' => $tax->id, 'name' => 'New Tax', 'rate' => 20]);
});

test('admin can delete a tax config', function () {
    $tax = TaxConfig::factory()->create();

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.inventory.tax-configs.destroy', $tax));

    $response->assertRedirect();
    $this->assertSoftDeleted('tax_configs', ['id' => $tax->id]);
});

test('tax rate must be between 0 and 100', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.tax-configs.store'), [
            'name' => 'Invalid Tax',
            'rate' => 150,
        ]);

    $response->assertSessionHasErrors('rate');
});

test('tax name is required', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.tax-configs.store'), [
            'name' => '',
            'rate' => 10,
        ]);

    $response->assertSessionHasErrors('name');
});

test('formatted rate attribute works', function () {
    $tax = TaxConfig::factory()->create(['rate' => 15.5]);

    expect($tax->formatted_rate)->toBe('15.5%');
});
