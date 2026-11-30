<?php

use App\Enums\UserType;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Purchase\PurchaseOrderItem;
use App\Models\Purchase\Supplier;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create(['type' => UserType::SUPER_ADMIN]);
    $this->actingAs($this->user);

    $this->supplier = Supplier::factory()->create();
    $this->warehouse = Warehouse::factory()->create();
    $this->product = Product::factory()->create(['cost_price' => 50]);
});

test('purchase order edit page can be rendered for a draft order', function () {
    $order = PurchaseOrder::factory()->create([
        'supplier_id' => $this->supplier->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => PurchaseOrder::STATUS_DRAFT,
        'created_by' => $this->user->id,
    ]);

    PurchaseOrderItem::create([
        'purchase_order_id' => $order->id,
        'product_id' => $this->product->id,
        'quantity' => 5,
        'unit_price' => 50,
        'tax_rate' => 0,
        'tax_amount' => 0,
        'discount_percent' => 0,
        'discount_amount' => 0,
        'total' => 250,
    ]);

    $response = $this->get(route('admin.purchase.orders.edit', $order));

    $response->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Admin/Purchase/Orders/Edit')
            ->has('order')
            ->has('suppliers')
            ->has('warehouses')
            ->has('products')
        );
});

test('purchase order edit page can be rendered for a pending order', function () {
    $order = PurchaseOrder::factory()->create([
        'supplier_id' => $this->supplier->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => PurchaseOrder::STATUS_PENDING,
        'created_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.purchase.orders.edit', $order));

    $response->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Admin/Purchase/Orders/Edit')
        );
});

test('purchase order edit page redirects for non-editable orders', function () {
    $order = PurchaseOrder::factory()->create([
        'supplier_id' => $this->supplier->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => PurchaseOrder::STATUS_APPROVED,
        'created_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.purchase.orders.edit', $order));

    $response->assertRedirect();
});
