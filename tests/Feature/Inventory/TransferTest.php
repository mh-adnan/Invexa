<?php

namespace Tests\Feature\Inventory;

use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\StockTransfer;
use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected $sourceWarehouse;

    protected $destWarehouse;

    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['user_type' => 'admin']);
        $this->actingAs($this->user);

        $this->sourceWarehouse = Warehouse::factory()->create(['name' => 'Source']);
        $this->destWarehouse = Warehouse::factory()->create(['name' => 'Destination']);

        $this->product = Product::factory()->create();

        // Add stock to source
        Stock::factory()->create([
            'warehouse_id' => $this->sourceWarehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
        ]);
    }

    public function test_can_list_transfers()
    {
        StockTransfer::factory()->create([
            'source_warehouse_id' => $this->sourceWarehouse->id,
            'destination_warehouse_id' => $this->destWarehouse->id,
        ]);

        $response = $this->get(route('admin.inventory.transfers.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_transfer_draft()
    {
        $response = $this->post(route('admin.inventory.transfers.store'), [
            'source_warehouse_id' => $this->sourceWarehouse->id,
            'destination_warehouse_id' => $this->destWarehouse->id,
            'transfer_date' => now()->toDateString(),
            'status' => 'draft',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 10,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('stock_transfers', [
            'status' => 'draft',
            'source_warehouse_id' => $this->sourceWarehouse->id,
        ]);
        $this->assertDatabaseHas('stock_transfer_items', [
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);
    }

    public function test_can_approve_transfer()
    {
        $transfer = StockTransfer::factory()->create([
            'source_warehouse_id' => $this->sourceWarehouse->id,
            'destination_warehouse_id' => $this->destWarehouse->id,
            'status' => 'draft',
        ]);

        $transfer->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);

        $response = $this->post(route('admin.inventory.transfers.approve', $transfer->id));

        $response->assertRedirect();
        $this->assertEquals('pending', $transfer->fresh()->status);
        $this->assertNotNull($transfer->fresh()->approved_at);
    }

    public function test_cannot_approve_transfer_with_insufficient_stock()
    {
        $transfer = StockTransfer::factory()->create([
            'source_warehouse_id' => $this->sourceWarehouse->id,
            'destination_warehouse_id' => $this->destWarehouse->id,
            'status' => 'draft',
        ]);

        // Request 200, have 100
        $transfer->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 200,
        ]);

        $response = $this->post(route('admin.inventory.transfers.approve', $transfer->id));

        $response->assertSessionHasErrors();
        $this->assertEquals('draft', $transfer->fresh()->status);
    }

    public function test_can_ship_transfer()
    {
        $transfer = StockTransfer::factory()->create([
            'source_warehouse_id' => $this->sourceWarehouse->id,
            'destination_warehouse_id' => $this->destWarehouse->id,
            'status' => 'pending',
        ]);

        $transfer->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);

        $response = $this->post(route('admin.inventory.transfers.ship', $transfer->id));

        $response->assertRedirect();
        $this->assertEquals('in_transit', $transfer->fresh()->status);

        // Check source stock deducted
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $this->sourceWarehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 90, // 100 - 10
        ]);
    }

    public function test_can_receive_transfer()
    {
        $transfer = StockTransfer::factory()->create([
            'source_warehouse_id' => $this->sourceWarehouse->id,
            'destination_warehouse_id' => $this->destWarehouse->id,
            'status' => 'in_transit',
        ]);

        $item = $transfer->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 10,
            'received_quantity' => 0,
        ]);

        $response = $this->post(route('admin.inventory.transfers.receive', $transfer->id), [
            'items' => [
                [
                    'id' => $item->id,
                    'received_quantity' => 10,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertEquals('completed', $transfer->fresh()->status);

        // Check destination stock added
        $this->assertDatabaseHas('stocks', [
            'warehouse_id' => $this->destWarehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 10,
        ]);
    }
}
