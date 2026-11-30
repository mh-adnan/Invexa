<?php

namespace App\Services;

use App\Models\Inventory\OpeningStock;
use App\Models\Inventory\Stock;
use App\Models\Inventory\StockAdjustment;
use App\Models\Inventory\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Get or create stock record for product in warehouse.
     */
    public function getOrCreateStock(int $productId, int $warehouseId): Stock
    {
        return Stock::getOrCreateStock($productId, $warehouseId);
    }

    /**
     * Add stock quantity with movement tracking.
     */
    public function addStock(
        int $productId,
        int $warehouseId,
        float $quantity,
        string $type,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?float $costPrice = null,
        ?string $notes = null,
        ?int $userId = null
    ): StockMovement {
        return DB::transaction(function () use ($productId, $warehouseId, $quantity, $type, $referenceType, $referenceId, $costPrice, $notes, $userId) {
            $stock = $this->getOrCreateStock($productId, $warehouseId);
            $balanceBefore = $stock->quantity;

            $stock->increment('quantity', $quantity);
            $stock->refresh();

            return StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'type' => $type,
                'quantity' => $quantity,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'balance_before' => $balanceBefore,
                'balance_after' => $stock->quantity,
                'cost_price' => $costPrice,
                'notes' => $notes,
                'created_by' => $userId ?? auth()->id(),
            ]);
        });
    }

    /**
     * Deduct stock quantity with movement tracking.
     */
    public function deductStock(
        int $productId,
        int $warehouseId,
        float $quantity,
        string $type,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $notes = null,
        ?int $userId = null
    ): StockMovement {
        return DB::transaction(function () use ($productId, $warehouseId, $quantity, $type, $referenceType, $referenceId, $notes, $userId) {
            $stock = $this->getOrCreateStock($productId, $warehouseId);
            $balanceBefore = $stock->quantity;

            $stock->decrement('quantity', $quantity);
            $stock->refresh();

            return StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'type' => $type,
                'quantity' => -$quantity,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'balance_before' => $balanceBefore,
                'balance_after' => $stock->quantity,
                'notes' => $notes,
                'created_by' => $userId ?? auth()->id(),
            ]);
        });
    }

    /**
     * Reserve stock for pending orders.
     */
    public function reserveStock(int $productId, int $warehouseId, float $quantity): bool
    {
        $stock = Stock::getStock($productId, $warehouseId);

        if (! $stock || $stock->available_quantity < $quantity) {
            return false;
        }

        $stock->increment('reserved_quantity', $quantity);

        return true;
    }

    /**
     * Release reserved stock.
     */
    public function releaseReservedStock(int $productId, int $warehouseId, float $quantity): bool
    {
        $stock = Stock::getStock($productId, $warehouseId);

        if (! $stock || $stock->reserved_quantity < $quantity) {
            return false;
        }

        $stock->decrement('reserved_quantity', $quantity);

        return true;
    }

    /**
     * Process opening stock entry.
     */
    public function processOpeningStock(OpeningStock $openingStock): StockMovement
    {
        return $this->addStock(
            $openingStock->product_id,
            $openingStock->warehouse_id,
            $openingStock->quantity,
            StockMovement::TYPE_OPENING,
            OpeningStock::class,
            $openingStock->id,
            $openingStock->cost_price,
            $openingStock->notes,
            $openingStock->created_by
        );
    }

    /**
     * Process stock adjustment after approval.
     */
    public function processAdjustment(StockAdjustment $adjustment): StockMovement
    {
        if ($adjustment->is_add) {
            return $this->addStock(
                $adjustment->product_id,
                $adjustment->warehouse_id,
                $adjustment->quantity,
                StockMovement::TYPE_ADJUSTMENT,
                StockAdjustment::class,
                $adjustment->id,
                null,
                $adjustment->notes,
                $adjustment->approved_by
            );
        }

        return $this->deductStock(
            $adjustment->product_id,
            $adjustment->warehouse_id,
            $adjustment->quantity,
            StockMovement::TYPE_ADJUSTMENT,
            StockAdjustment::class,
            $adjustment->id,
            $adjustment->notes,
            $adjustment->approved_by
        );
    }

    /**
     * Get stock summary for a product across all warehouses.
     */
    public function getProductStockSummary(int $productId): array
    {
        $stocks = Stock::with('warehouse')
            ->forProduct($productId)
            ->get();

        return [
            'total_quantity' => $stocks->sum('quantity'),
            'total_reserved' => $stocks->sum('reserved_quantity'),
            'total_available' => $stocks->sum('available_quantity'),
            'warehouses' => $stocks,
        ];
    }

    /**
     * Get all products with low stock.
     */
    public function getLowStockProducts()
    {
        return Stock::with(['product', 'warehouse'])
            ->whereHas('product', function ($query) {
                $query->whereColumn('stocks.quantity', '<=', 'products.min_stock_level')
                    ->where('min_stock_level', '>', 0);
            })
            ->get();
    }

    /**
     * Check if stock is available.
     */
    public function checkAvailability(int $productId, int $warehouseId, float $quantity): bool
    {
        $stock = Stock::getStock($productId, $warehouseId);

        return $stock && $stock->available_quantity >= $quantity;
    }
}
