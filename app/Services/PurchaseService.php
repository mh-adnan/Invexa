<?php

namespace App\Services;

use App\Models\Inventory\Stock;
use App\Models\Inventory\StockMovement;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Purchase\PurchaseOrderItem;
use App\Models\Purchase\PurchaseReceive;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function __construct(
        protected StockService $stockService,
        protected BatchService $batchService
    ) {}

    /**
     * Create a new purchase order
     */
    public function createOrder(array $data, array $items): PurchaseOrder
    {
        return DB::transaction(function () use ($data, $items) {
            $order = PurchaseOrder::create([
                ...$data,
                'order_number' => PurchaseOrder::generateOrderNumber(),
                'status' => PurchaseOrder::STATUS_DRAFT,
                'created_by' => auth()->id(),
            ]);

            foreach ($items as $item) {
                $orderItem = $order->items()->create($item);
                $orderItem->calculateTotals();
            }

            $order->calculateTotals();

            return $order->fresh(['items.product', 'supplier', 'warehouse']);
        });
    }

    /**
     * Update purchase order items
     */
    public function updateOrder(PurchaseOrder $order, array $data, array $items): PurchaseOrder
    {
        if (! $order->is_editable) {
            throw new \InvalidArgumentException('Order cannot be edited in current status');
        }

        return DB::transaction(function () use ($order, $data, $items) {
            $order->update($data);
            $order->items()->delete();

            foreach ($items as $item) {
                $orderItem = $order->items()->create($item);
                $orderItem->calculateTotals();
            }

            $order->calculateTotals();

            return $order->fresh(['items.product', 'supplier', 'warehouse']);
        });
    }

    /**
     * Submit order for approval
     */
    public function submitForApproval(PurchaseOrder $order): PurchaseOrder
    {
        if ($order->status !== PurchaseOrder::STATUS_DRAFT) {
            throw new \InvalidArgumentException('Only draft orders can be submitted');
        }

        $order->update(['status' => PurchaseOrder::STATUS_PENDING]);

        return $order->fresh();
    }

    /**
     * Approve purchase order
     */
    public function approve(PurchaseOrder $order, ?int $userId = null): PurchaseOrder
    {
        if ($order->status !== PurchaseOrder::STATUS_PENDING) {
            throw new \InvalidArgumentException('Only pending orders can be approved');
        }

        $order->update([
            'status' => PurchaseOrder::STATUS_APPROVED,
            'approved_by' => $userId ?? auth()->id(),
            'approved_at' => now(),
        ]);

        return $order->fresh();
    }

    /**
     * Receive goods against a purchase order
     */
    public function receiveGoods(PurchaseOrder $order, array $receiveData, array $items): PurchaseReceive
    {
        if (! $order->can_receive) {
            throw new \InvalidArgumentException('Order cannot receive goods in current status');
        }

        return DB::transaction(function () use ($order, $receiveData, $items) {
            $receive = PurchaseReceive::create([
                'receive_number' => PurchaseReceive::generateReceiveNumber(),
                'purchase_order_id' => $order->id,
                'warehouse_id' => $receiveData['warehouse_id'] ?? $order->warehouse_id,
                'receive_date' => $receiveData['receive_date'] ?? now(),
                'status' => PurchaseReceive::STATUS_COMPLETED,
                'notes' => $receiveData['notes'] ?? null,
                'received_by' => auth()->id(),
            ]);

            foreach ($items as $item) {
                $orderItem = PurchaseOrderItem::find($item['purchase_order_item_id']);

                if (! $orderItem) {
                    continue;
                }

                // Create receive item
                $receiveItem = $receive->items()->create([
                    'purchase_order_item_id' => $orderItem->id,
                    'product_id' => $orderItem->product_id,
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'] ?? $orderItem->unit_price,
                    'batch_id' => $item['batch_id'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ]);

                // Update order item received quantity
                $orderItem->increment('received_quantity', $item['quantity']);

                // Add to stock
                $this->stockService->addStock(
                    $orderItem->product_id,
                    $receive->warehouse_id,
                    $item['quantity'],
                    StockMovement::TYPE_IN,
                    PurchaseReceive::class,
                    $receive->id,
                    $item['unit_cost'] ?? $orderItem->unit_price,
                    "Received via GRN {$receive->receive_number}"
                );

                // Create or update batch if needed
                if (isset($item['batch_number']) && $item['batch_number']) {
                    $batch = $this->batchService->createBatch(
                        $orderItem->product_id,
                        $receive->warehouse_id,
                        $item['quantity'],
                        $item['batch_number'],
                        $item['manufacturing_date'] ?? null,
                        $item['expiry_date'] ?? null,
                        $item['unit_cost'] ?? $orderItem->unit_price
                    );
                    $receiveItem->update(['batch_id' => $batch->id]);
                }
            }

            // Update order status
            $this->updateOrderStatus($order);

            return $receive->fresh(['items.product', 'purchaseOrder']);
        });
    }

    /**
     * Update order status based on received quantities
     */
    protected function updateOrderStatus(PurchaseOrder $order): void
    {
        $order->load('items');

        $allFullyReceived = $order->items->every(fn ($item) => $item->is_fully_received);
        $anyReceived = $order->items->some(fn ($item) => $item->received_quantity > 0);

        if ($allFullyReceived) {
            $order->update(['status' => PurchaseOrder::STATUS_COMPLETED]);
        } elseif ($anyReceived) {
            $order->update(['status' => PurchaseOrder::STATUS_PARTIAL]);
        }
    }

    /**
     * Cancel a purchase order
     */
    public function cancel(PurchaseOrder $order, ?string $reason = null): PurchaseOrder
    {
        if (in_array($order->status, [PurchaseOrder::STATUS_COMPLETED, PurchaseOrder::STATUS_CANCELLED])) {
            throw new \InvalidArgumentException('Order cannot be cancelled');
        }

        $order->update([
            'status' => PurchaseOrder::STATUS_CANCELLED,
            'notes' => $reason ? ($order->notes ? $order->notes."\nCancelled: ".$reason : 'Cancelled: '.$reason) : $order->notes,
        ]);

        return $order->fresh();
    }

    /**
     * Get order summary statistics
     */
    public function getOrderStats(?int $supplierId = null): array
    {
        $query = PurchaseOrder::query()
            ->when($supplierId, fn ($q) => $q->forSupplier($supplierId));

        return [
            'total_orders' => $query->count(),
            'pending_orders' => (clone $query)->pending()->count(),
            'total_value' => (clone $query)->sum('total'),
            'pending_value' => (clone $query)->pending()->sum('total'),
        ];
    }
}
