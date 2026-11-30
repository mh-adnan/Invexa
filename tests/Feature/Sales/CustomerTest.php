<?php

use App\Enums\UserType;
use App\Models\Sales\Customer;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create(['type' => UserType::SUPER_ADMIN]);
    $this->actingAs($this->user);
});

test('customers index page can be rendered', function () {
    Customer::factory()->count(3)->create();

    $response = $this->get(route('admin.sales.customers.index'));

    $response->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Admin/Sales/Customers/Index')
            ->has('customers.data', 3)
        );
});

test('can create a customer', function () {
    $data = Customer::factory()->make()->toArray();
    $data['customer_type'] = 'retail';
    $data['status'] = 'active';

    $response = $this->post(route('admin.sales.customers.store'), $data);

    $response->assertRedirect(route('admin.sales.customers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('customers', [
        'email' => $data['email'],
        'code' => $data['code'],
    ]);
});

test('can update a customer', function () {
    $customer = Customer::factory()->create();
    $data = $customer->toArray();
    $data['name'] = 'Updated Name';

    $response = $this->put(route('admin.sales.customers.update', $customer), $data);

    $response->assertRedirect(route('admin.sales.customers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'name' => 'Updated Name',
    ]);
});

test('can delete a customer', function () {
    $customer = Customer::factory()->create();

    $response = $this->delete(route('admin.sales.customers.destroy', $customer));

    $response->assertRedirect(route('admin.sales.customers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('customers', [
        'id' => $customer->id,
    ]);
});
