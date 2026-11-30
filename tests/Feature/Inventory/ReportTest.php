<?php

namespace Tests\Feature\Inventory;

use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\StockMovement;
use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['user_type' => 'admin']);
        $this->actingAs($this->user);
    }

    public function test_stock_status_report_load()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['cost_price' => 50]);
        Stock::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity' => 10,
        ]);

        $response = $this->get(route('admin.inventory.reports.stock-status'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Inventory/Reports/StockStatus')
            ->has('stocks.data', 1)
        );
    }

    public function test_stock_movements_report_load()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create();
        StockMovement::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 10,
            'balance_after' => 10,
        ]);

        $response = $this->get(route('admin.inventory.reports.stock-movements'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Inventory/Reports/StockMovements')
            ->has('movements.data', 1)
        );
    }

    public function test_expiry_report_load()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create();
        Batch::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_number' => 'BATCH-EXP',
            'quantity' => 10,
            'expiry_date' => now()->addDays(5), // Expires in 5 days
            'status' => 'active',
        ]);

        $response = $this->get(route('admin.inventory.reports.expiry', ['days' => 7]));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Inventory/Reports/Expiry')
            ->has('batches.data', 1)
        );
    }

    public function test_low_stock_report_load()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['min_stock_level' => 20]);
        Stock::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity' => 5, // Below 20
        ]);

        $response = $this->get(route('admin.inventory.reports.low-stock'));
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Inventory/Reports/LowStock')
            ->has('products.data', 1)
        );
    }
}
