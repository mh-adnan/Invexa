<?php

use App\Enums\UserType;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Models\Sales\Customer;
use App\Models\Sales\SalesOrder;
use App\Models\Sales\SalesOrderItem;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create(['type' => UserType::SUPER_ADMIN]);
    $this->actingAs($this->user);

    $this->customer = Customer::factory()->create();
    $this->warehouse = Warehouse::factory()->create();
    $this->product = Product::factory()->create(['selling_price' => 100]);
});

test('sales orders page can be rendered', function () {
    SalesOrder::factory()->create([
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
    ]);

    $response = $this->get(route('admin.sales.orders.index'));

    $response->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Admin/Sales/Orders/Index')
            ->has('orders.data', 1)
        );
});

test('can create a sales order', function () {
    $data = [
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
        'order_date' => now()->toDateString(),
        'items' => [
            [
                'product_id' => $this->product->id,
                'quantity' => 2,
                'unit_price' => 100,
            ],
        ],
    ];

    $response = $this->post(route('admin.sales.orders.store'), $data);

    $response->assertRedirect(route('admin.sales.orders.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('sales_orders', [
        'customer_id' => $this->customer->id,
        'total' => 200, // 2 * 100
        'status' => 'draft',
    ]);

    $this->assertDatabaseHas('sales_order_items', [
        'product_id' => $this->product->id,
        'quantity' => 2,
    ]);
});

test('can confirm a sales order', function () {
    $order = SalesOrder::factory()->create([
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => 'draft',
    ]);

    $response = $this->post(route('admin.sales.orders.confirm', $order));

    $response->assertRedirect();
    $this->assertDatabaseHas('sales_orders', [
        'id' => $order->id,
        'status' => 'confirmed',
    ]);
});

test('can cancel a sales order', function () {
    $order = SalesOrder::factory()->create([
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => 'draft',
    ]);

    $response = $this->post(route('admin.sales.orders.cancel', $order));

    $response->assertRedirect();
    $this->assertDatabaseHas('sales_orders', [
        'id' => $order->id,
        'status' => 'cancelled',
    ]);
});

test('cannot confirm sales order if stock is insufficient', function () {
    $order = SalesOrder::factory()->create([
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => 'draft',
    ]);

    // Create item but no stock added for product
    SalesOrderItem::create([
        'sales_order_id' => $order->id,
        'product_id' => $this->product->id,
        'quantity' => 10,
        'unit_price' => 100,
        'total' => 1000,
    ]);

    $response = $this->post(route('admin.sales.orders.confirm', $order));

    $response->assertSessionHasErrors('items');

    $this->assertDatabaseHas('sales_orders', [
        'id' => $order->id,
        'status' => 'draft',
    ]);
});

test('can process a sales order', function () {
    $order = SalesOrder::factory()->create([
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => SalesOrder::STATUS_CONFIRMED,
    ]);

    // Create item with sufficient stock
    SalesOrderItem::create([
        'sales_order_id' => $order->id,
        'product_id' => $this->product->id,
        'quantity' => 5,
        'unit_price' => 100,
        'total' => 500,
    ]);

    // Add initial stock
    $this->stockService = app(\App\Services\StockService::class);
    $this->stockService->addStock(
        $this->product->id,
        $this->warehouse->id,
        10,
        \App\Models\Inventory\StockMovement::TYPE_IN,
        null, null, 50, 'Initial'
    );

    $response = $this->post(route('admin.sales.orders.process', $order));

    $response->assertRedirect();
    $this->assertDatabaseHas('sales_orders', [
        'id' => $order->id,
        'status' => 'shipped',
    ]);

    // Check stock deduction
    $stock = \App\Models\Inventory\Stock::where('product_id', $this->product->id)
        ->where('warehouse_id', $this->warehouse->id)
        ->first();
    expect((float) $stock->quantity)->toBe(5.0);
});

test('calculateTotals correctly sets item totals', function () {
    $order = SalesOrder::factory()->create([
        'customer_id' => $this->customer->id,
        'warehouse_id' => $this->warehouse->id,
        'status' => SalesOrder::STATUS_DRAFT,
    ]);

    $itemData = [
        'product_id' => $this->product->id,
        'quantity' => 2,
        'unit_price' => 100,
        'tax_rate' => 10, // 10% tax
        'discount_percent' => 0,
    ];

    // Simulate functionality of adding item via service logic or direct creation
    // To properly test the fix, we should use the service or the model method directly on a new instance
    $item = new SalesOrderItem($itemData);
    $item->sales_order_id = $order->id;
    $item->calculateTotals();
    $item->save();

    $this->assertDatabaseHas('sales_order_items', [
        'id' => $item->id,
        'total' => 220, // (2 * 100) + 10% tax
    ]);

    expect((float) $item->total)->toBe(220.0);
});
