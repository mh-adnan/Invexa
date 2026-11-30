<?php

namespace App\Services;

use App\Models\Inventory\Batch;
use App\Models\Inventory\SerialMovement;
use App\Models\Inventory\SerialNumber;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SerialService
{
    /**
     * Create serial numbers for a batch
     */
    public function createSerials(
        int $productId,
        int $warehouseId,
        array $serialNumbers,
        ?int $batchId = null,
        ?int $userId = null
    ): Collection {
        $created = collect();

        DB::transaction(function () use ($productId, $warehouseId, $serialNumbers, $batchId, $userId, &$created) {
            foreach ($serialNumbers as $serial) {
                $serialNumber = SerialNumber::create([
                    'product_id' => $productId,
                    'warehouse_id' => $warehouseId,
                    'batch_id' => $batchId,
                    'serial_number' => $serial,
                    'status' => SerialNumber::STATUS_IN_STOCK,
                ]);

                // Create initial movement
                SerialMovement::create([
                    'serial_number_id' => $serialNumber->id,
                    'from_status' => null,
                    'to_status' => SerialNumber::STATUS_IN_STOCK,
                    'movement_type' => 'creation',
                    'to_warehouse_id' => $warehouseId,
                    'created_by' => $userId ?? auth()->id(),
                ]);

                $created->push($serialNumber);
            }
        });

        return $created;
    }

    /**
     * Reserve a serial number
     */
    public function reserve(SerialNumber $serial, ?string $referenceType = null, ?int $referenceId = null, ?int $userId = null): SerialNumber
    {
        if ($serial->status !== SerialNumber::STATUS_IN_STOCK) {
            throw new \InvalidArgumentException('Serial number is not available for reservation');
        }

        $serial->updateStatus(
            SerialNumber::STATUS_RESERVED,
            $referenceType,
            $referenceId,
            'Reserved',
            $userId
        );

        return $serial->fresh();
    }

    /**
     * Mark serial as sold
     */
    public function sell(SerialNumber $serial, ?int $customerId = null, ?string $referenceType = null, ?int $referenceId = null, ?int $userId = null): SerialNumber
    {
        if (! in_array($serial->status, [SerialNumber::STATUS_IN_STOCK, SerialNumber::STATUS_RESERVED])) {
            throw new \InvalidArgumentException('Serial number cannot be sold from current status');
        }

        DB::transaction(function () use ($serial, $customerId, $referenceType, $referenceId, $userId) {
            $serial->update(['sold_to_customer_id' => $customerId]);
            $serial->updateStatus(
                SerialNumber::STATUS_SOLD,
                $referenceType,
                $referenceId,
                'Sold',
                $userId
            );
        });

        return $serial->fresh();
    }

    /**
     * Return a sold serial
     */
    public function return(SerialNumber $serial, int $warehouseId, ?string $notes = null, ?int $userId = null): SerialNumber
    {
        if ($serial->status !== SerialNumber::STATUS_SOLD) {
            throw new \InvalidArgumentException('Serial number is not sold');
        }

        DB::transaction(function () use ($serial, $warehouseId, $notes, $userId) {
            $oldWarehouseId = $serial->warehouse_id;

            $serial->update([
                'warehouse_id' => $warehouseId,
                'sold_to_customer_id' => null,
            ]);

            SerialMovement::create([
                'serial_number_id' => $serial->id,
                'from_status' => SerialNumber::STATUS_SOLD,
                'to_status' => SerialNumber::STATUS_RETURNED,
                'movement_type' => SerialMovement::TYPE_RETURN,
                'from_warehouse_id' => $oldWarehouseId,
                'to_warehouse_id' => $warehouseId,
                'notes' => $notes,
                'created_by' => $userId ?? auth()->id(),
            ]);

            $serial->update(['status' => SerialNumber::STATUS_RETURNED]);
        });

        return $serial->fresh();
    }

    /**
     * Transfer serial to another warehouse
     */
    public function transfer(SerialNumber $serial, int $toWarehouseId, ?string $notes = null, ?int $userId = null): SerialNumber
    {
        if ($serial->status !== SerialNumber::STATUS_IN_STOCK) {
            throw new \InvalidArgumentException('Only in-stock serials can be transferred');
        }

        $fromWarehouseId = $serial->warehouse_id;

        DB::transaction(function () use ($serial, $fromWarehouseId, $toWarehouseId, $notes, $userId) {
            SerialMovement::create([
                'serial_number_id' => $serial->id,
                'from_status' => $serial->status,
                'to_status' => $serial->status,
                'movement_type' => SerialMovement::TYPE_WAREHOUSE_TRANSFER,
                'from_warehouse_id' => $fromWarehouseId,
                'to_warehouse_id' => $toWarehouseId,
                'notes' => $notes,
                'created_by' => $userId ?? auth()->id(),
            ]);

            $serial->update(['warehouse_id' => $toWarehouseId]);
        });

        return $serial->fresh();
    }

    /**
     * Mark serial as damaged
     */
    public function markDamaged(SerialNumber $serial, ?string $notes = null, ?int $userId = null): SerialNumber
    {
        $serial->updateStatus(
            SerialNumber::STATUS_DAMAGED,
            null,
            null,
            $notes ?? 'Marked as damaged',
            $userId
        );

        return $serial->fresh();
    }

    /**
     * Mark serial as lost
     */
    public function markLost(SerialNumber $serial, ?string $notes = null, ?int $userId = null): SerialNumber
    {
        $serial->updateStatus(
            SerialNumber::STATUS_LOST,
            null,
            null,
            $notes ?? 'Marked as lost',
            $userId
        );

        return $serial->fresh();
    }

    /**
     * Get available serials for a product
     */
    public function getAvailableSerials(int $productId, ?int $warehouseId = null, ?int $batchId = null): Collection
    {
        return SerialNumber::forProduct($productId)
            ->when($warehouseId, fn ($q, $v) => $q->inWarehouse($v))
            ->when($batchId, fn ($q, $v) => $q->inBatch($v))
            ->inStock()
            ->with(['batch', 'warehouse'])
            ->get();
    }

    /**
     * Find serial by number
     */
    public function findBySerialNumber(string $serialNumber, ?int $productId = null): ?SerialNumber
    {
        return SerialNumber::where('serial_number', $serialNumber)
            ->when($productId, fn ($q, $v) => $q->forProduct($v))
            ->with(['product', 'batch', 'warehouse'])
            ->first();
    }

    /**
     * Get serial movement history
     */
    public function getSerialHistory(int $serialNumberId): Collection
    {
        return SerialMovement::forSerial($serialNumberId)
            ->with(['fromWarehouse', 'toWarehouse', 'createdBy'])
            ->orderByDesc('created_at')
            ->get();
    }
}
