<?php

namespace Database\Seeders;

use App\Models\Inventory\OpeningStock;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Services\StockService;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function __construct(protected StockService $stockService) {}

    public function run(): void
    {
        $products = Product::all();
        $warehouses = Warehouse::all();

        if ($products->isEmpty() || $warehouses->isEmpty()) {
            return;
        }

        foreach ($warehouses as $warehouse) {
            foreach ($products as $product) {
                // Check if stock already exists to avoid duplication if re-run without wipe
                $currentStock = $this->stockService->getProductStockSummary($product->id)['warehouses']->where('warehouse_id', $warehouse->id)->first();

                if ($currentStock && $currentStock->quantity > 0) {
                    continue;
                }

                $quantity = rand(100, 500); // Random integer quantity

                // Create Opening Stock record (which triggers stock movement via service if consistent, but here we use service directly)
                // Actually, let's use the OpeningStock model and then process it, mimicking real flow,
                // OR just use addStock directly. Using OpeningStock is beneficial for audit trail.

                // Check if OpeningStock already exists for this product/warehouse to prevent unique constraint violation
                $openingStock = OpeningStock::firstOrCreate([
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                ], [
                    'quantity' => $quantity,
                    'cost_price' => $product->cost_price,
                    'date' => now(),
                    'notes' => 'Seeded Opening Stock',
                    'created_by' => 1,
                ]);

                // Only process if it was just created (or check if it was already processed if you want to be robust,
                // but for seeding, we assume if it exists, it's processed or we skip)
                if ($openingStock->wasRecentlyCreated) {
                    $this->stockService->processOpeningStock($openingStock);
                }
            }
        }
    }
}
