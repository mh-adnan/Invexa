<?php

namespace Tests\Feature\Inventory;

use App\Enums\UserType;
use App\Jobs\Inventory\CheckExpiredBatchesJob;
use App\Jobs\Inventory\CheckExpiringBatchesJob;
use App\Jobs\Inventory\CheckLowStockJob;
use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlertJobTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['user_type' => UserType::ADMIN]);
    }

    public function test_low_stock_job_creates_notification()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['min_stock_level' => 20]);
        Stock::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        (new CheckLowStockJob)->handle();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->admin->id,
            'type' => 'inventory_alert',
            'title' => 'Low Stock Alert',
        ]);
    }

    public function test_expiring_batches_job_creates_notification()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create();
        Batch::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_number' => 'EXP-SOON',
            'quantity' => 10,
            'expiry_date' => now()->addDays(5),
            'status' => 'active',
        ]);

        (new CheckExpiringBatchesJob(30))->handle();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->admin->id,
            'type' => 'expiry_alert',
            'title' => 'Expiring Batches Alert',
        ]);
    }

    public function test_expired_batches_job_marks_expired()
    {
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create();
        $batch = Batch::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_number' => 'EXPIRED',
            'quantity' => 10,
            'expiry_date' => now()->subDay(), // Expired yesterday
            'status' => 'active',
        ]);

        (new CheckExpiredBatchesJob)->handle();

        $this->assertEquals('expired', $batch->fresh()->status);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->admin->id,
            'type' => 'expired_alert',
            'title' => 'Batches Expired',
        ]);
    }
}
