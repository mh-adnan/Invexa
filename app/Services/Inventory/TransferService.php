<?php

namespace App\Services\Inventory;

use App\Models\Inventory\StockMovement;
use App\Models\Inventory\StockTransfer;
use App\Models\Inventory\StockTransferItem;
use App\Models\Inventory\Warehouse;
use App\Services\BatchService;
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferService
{
    // ...


    public function __construct(
        protected StockService $stockService,
        protected BatchService $batchService
    ) {}

    public function createTransfer(array $data, array $items, int $userId): StockTransfer
    {
        return DB::transaction(function () use ($data, $items, $userId) {
            $data['transfer_number'] = StockTransfer::generateTransferNumber();
            $data['created_by'] = $userId;
            $data['status'] = StockTransfer::STATUS_DRAFT;

            $transfer = StockTransfer::create($data);

            foreach ($items as $item) {
                $this->addItemToTransfer($transfer, $item);
            }

            return $transfer;
        });
    }

    public function updateTransfer(StockTransfer $transfer, array $data, array $items): StockTransfer
    {
        if ($transfer->status !== StockTransfer::STATUS_DRAFT) {
            throw ValidationException::withMessages(['status' => 'Only draft transfers can be updated.']);
        }

        return DB::transaction(function () use ($transfer, $data, $items) {
            $transfer->update($data);

            // Sync items
            $transfer->items()->delete();

            foreach ($items as $item) {
                $this->addItemToTransfer($transfer, $item);
            }

            return $transfer;
        });
    }

    protected function addItemToTransfer(StockTransfer $transfer, array $itemData): StockTransferItem
    {
        return $transfer->items()->create($itemData);
    }

    public function approveTransfer(StockTransfer $transfer, int $userId): void
    {
        if ($transfer->status !== StockTransfer::STATUS_DRAFT) {
            throw ValidationException::withMessages(['status' => 'Only draft transfers can be approved.']);
        }

        // Validate stock availability
        foreach ($transfer->items as $item) {
            $available = $this->stockService->checkAvailability($item->product_id, $transfer->source_warehouse_id, $item->quantity);
            if (! $available) {
                throw ValidationException::withMessages(['items' => "Insufficient stock for product ID {$item->product_id} in source warehouse."]);
            }
        }

        $transfer->update([
            'status' => StockTransfer::STATUS_PENDING,
            'approved_by' => $userId,
        ]);
    }

    public function shipTransfer(StockTransfer $transfer): void
    {
        if ($transfer->status !== StockTransfer::STATUS_PENDING) {
            throw ValidationException::withMessages(['status' => 'Transfer must be pending approval to ship.']);
        }

        DB::transaction(function () use ($transfer) {
            foreach ($transfer->items as $item) {
                // Deduct from source
                $this->stockService->addStock(
                    $item->product_id,
                    $transfer->source_warehouse_id,
                    -$item->quantity,
                    StockMovement::TYPE_TRANSFER_OUT,
                    StockTransfer::class,
                    $transfer->id,
                    null,
                    "Transfer Out {$transfer->transfer_number}"
                );

                if ($item->batch_id) {
                    $this->batchService->decrementBatchQuantity(
                        $item->batch_id,
                        $item->quantity,
                        'stock_transfer_out',
                        $transfer->id
                    );
                }
            }

            $transfer->update(['status' => StockTransfer::STATUS_IN_TRANSIT]);
        });
    }

    public function receiveTransfer(StockTransfer $transfer, array $receivedItems): void
    {
        if ($transfer->status !== StockTransfer::STATUS_IN_TRANSIT) {
            throw ValidationException::withMessages(['status' => 'Transfer must be in transit to receive.']);
        }

        DB::transaction(function () use ($transfer, $receivedItems) {
            foreach ($receivedItems as $receivedItem) {
                $item = $transfer->items()->find($receivedItem['id']);

                if (! $item) {
                    continue;
                }

                $qtyToReceive = $receivedItem['received_quantity'];

                // Add to destination stock
                $this->stockService->addStock(
                    $item->product_id,
                    $transfer->destination_warehouse_id,
                    $qtyToReceive,
                    StockMovement::TYPE_TRANSFER_IN,
                    StockTransfer::class,
                    $transfer->id,
                    null,
                    "Transfer In {$transfer->transfer_number}"
                );

                // Handle Batches
                if ($item->batch_id) {
                    $sourceBatch = $this->batchService->getBatch($item->batch_id);

                    if ($sourceBatch) {
                        // Find or create batch in destination warehouse
                        $destBatch = \App\Models\Inventory\Batch::firstOrCreate(
                            [
                                'product_id' => $item->product_id,
                                'warehouse_id' => $transfer->destination_warehouse_id,
                                'batch_number' => $sourceBatch->batch_number,
                            ],
                            [
                                'manufacturing_date' => $sourceBatch->manufacturing_date,
                                'expiry_date' => $sourceBatch->expiry_date,
                                'cost_price' => $sourceBatch->cost_price,
                                'status' => 'active',
                                'quantity' => 0,
                                'available_quantity' => 0,
                            ]
                        );

                        // Add quantity to destination batch
                        $this->batchService->addToBatch($destBatch, $qtyToReceive);
                    }
                }

                $item->increment('received_quantity', $qtyToReceive);
            }

            // Re-check status
            $transfer->refresh();
            // If all items are fully received (received >= quantity)
            $allComplete = $transfer->items->every(fn ($i) => $i->received_quantity >= $i->quantity);

            if ($allComplete) {
                $transfer->update(['status' => StockTransfer::STATUS_COMPLETED]);
            }
        });
    }

    public function cancelTransfer(StockTransfer $transfer): void
    {
        if ($transfer->status === StockTransfer::STATUS_COMPLETED || $transfer->status === StockTransfer::STATUS_IN_TRANSIT) {
            throw ValidationException::withMessages(['status' => 'Cannot cancel completed or in-transit transfers.']);
        }

        $transfer->update(['status' => StockTransfer::STATUS_CANCELLED]);
    }

    public function deleteTransfer(StockTransfer $transfer): void
    {
        if ($transfer->status !== StockTransfer::STATUS_DRAFT) {
            throw ValidationException::withMessages(['status' => 'Only draft transfers can be deleted.']);
        }
        $transfer->delete();
    }
}
