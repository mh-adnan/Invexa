<?php

namespace App\Services;

use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use Illuminate\Support\Collection;

class BatchService
{
    /**
     * Create a new batch for a product
     */
    public function createBatch(
        int $productId,
        int $warehouseId,
        float $quantity,
        ?string $batchNumber = null,
        ?string $manufacturingDate = null,
        ?string $expiryDate = null,
        ?float $costPrice = null,
        ?string $notes = null
    ): Batch {
        return Batch::create([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
            'batch_number' => $batchNumber ?? Batch::generateBatchNumber($productId),
            'quantity' => $quantity,
            'available_quantity' => $quantity,
            'manufacturing_date' => $manufacturingDate,
            'expiry_date' => $expiryDate,
            'cost_price' => $costPrice,
            'status' => Batch::STATUS_ACTIVE,
            'notes' => $notes,
        ]);
    }

    /**
     * Add quantity to an existing batch
     */
    public function addToBatch(Batch $batch, float $quantity): Batch
    {
        $batch->update([
            'quantity' => $batch->quantity + $quantity,
            'available_quantity' => $batch->available_quantity + $quantity,
        ]);

        return $batch->fresh();
    }

    /**
     * Deduct quantity from a batch
     */
    public function deductFromBatch(Batch $batch, float $quantity): Batch
    {
        if ($batch->available_quantity < $quantity) {
            throw new \InvalidArgumentException('Insufficient quantity in batch');
        }

        $batch->update([
            'quantity' => $batch->quantity - $quantity,
            'available_quantity' => $batch->available_quantity - $quantity,
        ]);

        if ($batch->available_quantity <= 0) {
            $batch->update(['status' => Batch::STATUS_DEPLETED]);
        }

        return $batch->fresh();
    }

    /**
     * Get batches with available quantity for a product (FIFO order)
     */
    public function getAvailableBatches(int $productId, ?int $warehouseId = null): Collection
    {
        return Batch::forProduct($productId)
            ->when($warehouseId, fn ($q, $v) => $q->inWarehouse($v))
            ->active()
            ->withAvailableStock()
            ->orderBy('expiry_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get expiring batches within a given number of days
     */
    public function getExpiringSoonBatches(int $days = 30, ?int $warehouseId = null): Collection
    {
        return Batch::expiringSoon($days)
            ->when($warehouseId, fn ($q, $v) => $q->inWarehouse($v))
            ->with(['product', 'warehouse'])
            ->orderBy('expiry_date', 'asc')
            ->get();
    }

    /**
     * Get already expired batches
     */
    public function getExpiredBatches(?int $warehouseId = null): Collection
    {
        return Batch::expiredItems()
            ->when($warehouseId, fn ($q, $v) => $q->inWarehouse($v))
            ->with(['product', 'warehouse'])
            ->orderBy('expiry_date', 'asc')
            ->get();
    }

    /**
     * Mark expired batches as expired
     */
    public function processExpiredBatches(): int
    {
        return Batch::where('status', Batch::STATUS_ACTIVE)
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->update(['status' => Batch::STATUS_EXPIRED]);
    }

    /**
     * Quarantine a batch
     */
    public function quarantineBatch(Batch $batch, ?string $reason = null): Batch
    {
        $batch->update([
            'status' => Batch::STATUS_QUARANTINED,
            'notes' => $reason ? ($batch->notes ? $batch->notes."\n".$reason : $reason) : $batch->notes,
        ]);

        return $batch->fresh();
    }

    /**
     * Decrement quantity from a batch (alias for deductFromBatch with tracking info support if needed later)
     */
    public function decrementBatchQuantity(int $batchId, float $quantity, string $reason, int $referenceId): void
    {
        $batch = Batch::findOrFail($batchId);
        $this->deductFromBatch($batch, $quantity);

        // If we want to track batch movements specifically, we could add that here.
        // For now, simple deduction.
    }

    /**
     * Increment quantity to a batch (alias for addToBatch)
     */
    public function incrementBatchQuantity(int $batchId, float $quantity, string $reason, int $referenceId): void
    {
        $batch = Batch::findOrFail($batchId);
        $this->addToBatch($batch, $quantity);
    }

    public function getBatch(int $id): ?Batch
    {
        return Batch::find($id);
    }

    /**
     * Get batch stock summary for a product
     */
    public function getBatchSummary(int $productId): array
    {
        $batches = Batch::forProduct($productId)
            ->with('warehouse')
            ->get();

        return [
            'total_batches' => $batches->count(),
            'active_batches' => $batches->where('status', Batch::STATUS_ACTIVE)->count(),
            'total_quantity' => $batches->sum('quantity'),
            'available_quantity' => $batches->sum('available_quantity'),
            'expiring_soon' => $batches->filter(fn ($b) => $b->is_expiring_soon)->count(),
            'expired' => $batches->where('status', Batch::STATUS_EXPIRED)->count(),
            'batches' => $batches,
        ];
    }
}
