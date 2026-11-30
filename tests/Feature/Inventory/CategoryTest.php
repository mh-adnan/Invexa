<?php

use App\Models\Inventory\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    \Illuminate\Support\Facades\Gate::define(\App\Constants\Permissions::ACCESS_INVENTORY, fn () => true);
});

test('admin can view categories index', function () {
    Category::factory()->count(3)->create();

    $response = $this->actingAs($this->admin)
        ->get(route('admin.inventory.categories.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/Inventory/Categories/Index')
        ->has('categories.data', 3)
    );
});

test('admin can create a category', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.categories.store'), [
            'name' => 'Electronics',
            'description' => 'Electronic products',
            'status' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('categories', ['name' => 'Electronics']);
});

test('category slug is auto-generated', function () {
    $category = Category::create(['name' => 'Test Category']);

    expect($category->slug)->toBe('test-category');
});

test('admin can update a category', function () {
    $category = Category::factory()->create(['name' => 'Old Name']);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.inventory.categories.update', $category), [
            'name' => 'New Name',
            'status' => true,
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'New Name']);
});

test('admin can delete a category', function () {
    $category = Category::factory()->create();

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.inventory.categories.destroy', $category));

    $response->assertRedirect();
    $this->assertSoftDeleted('categories', ['id' => $category->id]);
});

test('category can have parent category', function () {
    $parent = Category::factory()->create(['name' => 'Electronics']);
    $child = Category::factory()->child($parent)->create(['name' => 'Phones']);

    expect($child->parent->id)->toBe($parent->id);
    expect($parent->children)->toHaveCount(1);
});

test('category name is required', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.inventory.categories.store'), [
            'name' => '',
        ]);

    $response->assertSessionHasErrors('name');
});

test('category products relationship works', function () {
    $category = Category::factory()->create();

    expect($category->products)->toBeEmpty();
});
