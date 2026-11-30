<?php

use App\Models\Inventory\Category;
use App\Models\Inventory\Product;
use App\Models\Inventory\TaxConfig;
use App\Models\Inventory\UnitOfMeasurement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    \Illuminate\Support\Facades\Gate::define(\App\Constants\Permissions::ACCESS_INVENTORY, fn () => true);
});

test('admin can view products index', function () {
    Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    Product::factory()->count(3)->create();

    $response = $this->actingAs($this->admin)
        ->get(route('admin.inventory.products.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/Inventory/Products/Index')
        ->has('products.data', 3)
    );
});

test('admin can create a product', function () {
    $category = Category::factory()->create();
    $unit = UnitOfMeasurement::factory()->create();

    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.products.store'), [
            'name' => 'Test Product',
            'cost_price' => 100,
            'selling_price' => 150,
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'status' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('products', ['name' => 'Test Product']);
});

test('product sku is auto-generated', function () {
    Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    $product = Product::factory()->create(['name' => 'Test Product']);

    expect($product->sku)->not->toBeNull();
    expect($product->sku)->toStartWith('PRD-');
});

test('admin can update a product', function () {
    Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    $product = Product::factory()->create(['name' => 'Old Name']);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.inventory.products.update', $product), [
            'name' => 'New Name',
            'cost_price' => 100,
            'selling_price' => 150,
            'status' => true,
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'New Name']);
});

test('admin can delete a product', function () {
    Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    $product = Product::factory()->create();

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.inventory.products.destroy', $product));

    $response->assertRedirect();
    $this->assertSoftDeleted('products', ['id' => $product->id]);
});

test('product name is required', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.products.store'), [
            'name' => '',
            'cost_price' => 100,
            'selling_price' => 150,
        ]);

    $response->assertSessionHasErrors('name');
});

test('product prices must be non-negative', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.products.store'), [
            'name' => 'Test',
            'cost_price' => -10,
            'selling_price' => 150,
        ]);

    $response->assertSessionHasErrors('cost_price');
});

test('product belongs to category', function () {
    $category = Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    expect($product->category->id)->toBe($category->id);
});

test('product has tax relationship', function () {
    Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    $tax = TaxConfig::factory()->create();
    $product = Product::factory()->create(['tax_id' => $tax->id]);

    expect($product->tax->id)->toBe($tax->id);
});

test('active scope filters inactive products', function () {
    Category::factory()->create();
    UnitOfMeasurement::factory()->create();
    Product::factory()->create(['status' => true]);
    Product::factory()->create(['status' => false]);

    expect(Product::active()->count())->toBe(1);
});
