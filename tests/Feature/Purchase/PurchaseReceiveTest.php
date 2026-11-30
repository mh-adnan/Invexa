<?php

use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\Warehouse;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Purchase\PurchaseReceive;
use App\Models\Purchase\Supplier;
use App\Models\User;
use App\Services\PurchaseService;
use App\Services\StockService;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->stockService = app(StockService::class);
    $this->purchaseService = app(PurchaseService::class);
});

test('can receive goods for a purchase order', function () {
    $warehouse = Warehouse::factory()->create();
    $supplier = Supplier::factory()->create();
    $product = Product::factory()->create();

    $order = PurchaseOrder::factory()->create([
        'warehouse_id' => $warehouse->id,
        'supplier_id' => $supplier->id,
        'status' => PurchaseOrder::STATUS_APPROVED,
    ]);

    $orderItem = $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 10,
        'unit_price' => 100,
        'total' => 1000,
    ]);

    $receiveData = [
        'warehouse_id' => $warehouse->id,
        'receive_date' => now(),
        'notes' => 'Test receive',
    ];

    $items = [
        [
            'purchase_order_item_id' => $orderItem->id,
            'quantity' => 5,
            'unit_cost' => 100,
            'batch_number' => 'BATCH-001', // Optional
        ]
    ];

    // This calls PurchaseService::receiveGoods which had the TypeError
    $receive = $this->purchaseService->receiveGoods($order, $receiveData, $items);

    expect($receive)->toBeInstanceOf(PurchaseReceive::class);
    expect($receive->items)->toHaveCount(1);
    // Cast might make it string or float depending on model
    expect((float) $receive->items->first()->quantity)->toBe(5.0);

    // specific check for StockMovement creation
    $stock = Stock::where('product_id', $product->id)->where('warehouse_id', $warehouse->id)->first();
    expect((float) $stock->quantity)->toBe(5.0);
});
