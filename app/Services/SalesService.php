<?php

namespace App\Services;

use App\Models\Inventory\Batch;
use App\Models\Inventory\StockMovement;
use App\Models\Sales\SalesInvoice;
use App\Models\Sales\SalesOrder;
use App\Models\Sales\SalesOrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesService
{
    public function __construct(
        protected StockService $stockService,
        protected BatchService $batchService,
        protected SerialService $serialService
    ) {}

    public function createOrder(array $data, array $items, int $userId): SalesOrder
    {
        return DB::transaction(function () use ($data, $items, $userId) {
            $data['order_number'] = SalesOrder::generateOrderNumber();
            $data['created_by'] = $userId;
            $data['status'] = SalesOrder::STATUS_DRAFT; // Always start as draft

            $order = SalesOrder::create($data);

            foreach ($items as $item) {
                $this->addItemToOrder($order, $item);
            }

            $order->load('items');
            $order->calculateTotals();

            return $order;
        });
    }

    public function updateOrder(SalesOrder $order, array $data, array $items): SalesOrder
    {
        if ($order->status !== SalesOrder::STATUS_DRAFT) {
            throw ValidationException::withMessages(['status' => 'Only draft orders can be updated.']);
        }

        return DB::transaction(function () use ($order, $data, $items) {
            $order->update($data);

            // Sync items: Delete existing and recreate
            $order->items()->delete();

            foreach ($items as $item) {
                $this->addItemToOrder($order, $item);
            }

            $order->load('items');
            $order->calculateTotals();

            return $order;
        });
    }

    protected function addItemToOrder(SalesOrder $order, array $itemData): SalesOrderItem
    {
        $item = new SalesOrderItem($itemData);
        $item->sales_order_id = $order->id;
        $item->calculateTotals();
        $item->save();

        return $item;
    }

    public function confirmOrder(SalesOrder $order): void
    {
        if ($order->status !== SalesOrder::STATUS_DRAFT) {
            return;
        }

        // Logic to reserve stock could go here (e.g. check availability)
        // For now, simple status change.
        foreach ($order->items as $item) {
            $available = $this->stockService->checkAvailability($item->product_id, $order->warehouse_id, $item->quantity);
            if (! $available) {
                $productName = $item->product->name ?? "Product ID {$item->product_id}";
                throw ValidationException::withMessages(['items' => "Insufficient stock for {$productName}"]);
            }
        }

        $order->update(['status' => SalesOrder::STATUS_CONFIRMED]);
    }

    public function processOrder(SalesOrder $order): void
    {
        if (! in_array($order->status, [SalesOrder::STATUS_CONFIRMED, SalesOrder::STATUS_PROCESSING])) {
            throw ValidationException::withMessages(['status' => 'Order must be confirmed or processing to ship.']);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                // Deduct stock
                $this->stockService->addStock(
                    $item->product_id,
                    $order->warehouse_id,
                    -$item->quantity, // Negative for deduction
                    StockMovement::TYPE_OUT,
                    SalesOrder::class,
                    $order->id,
                    null, // costPrice
                    "Shipped Order {$order->order_number}"
                );

                // If batch tracked, deduct from specific batch if provided, or FIFO?
                // For now assuming batch_id is set on item if strict batch tracking
                if ($item->batch_id) {
                    $this->batchService->decrementBatchQuantity(
                        $item->batch_id,
                        $item->quantity,
                        'sales_order',
                        $order->id
                    );
                }
            }

            $order->update(['status' => SalesOrder::STATUS_SHIPPED]);
        });
    }

    public function createInvoice(SalesOrder $order, int $userId): SalesInvoice
    {
        return DB::transaction(function () use ($order, $userId) {
            $invoice = SalesInvoice::create([
                'invoice_number' => SalesInvoice::generateInvoiceNumber(),
                'sales_order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'invoice_date' => now(),
                'due_date' => now()->addDays($order->customer->payment_terms),
                'subtotal' => $order->subtotal,
                'tax_amount' => $order->tax_amount,
                'discount_amount' => $order->discount_amount,
                'total' => $order->total,
                'status' => SalesInvoice::STATUS_SENT,
                'created_by' => $userId,
            ]);

            return $invoice;
        });
    }

    public function deliverOrder(SalesOrder $order): void
    {
        if ($order->status !== SalesOrder::STATUS_SHIPPED) {
            throw ValidationException::withMessages(['status' => 'Only shipped orders can be marked as delivered.']);
        }

        $order->update(['status' => SalesOrder::STATUS_DELIVERED]);
    }

    public function recordPayment(SalesOrder $order, float $amount): void
    {
        if ($order->status === SalesOrder::STATUS_CANCELLED) {
            throw ValidationException::withMessages(['status' => 'Cannot record payment for cancelled orders.']);
        }

        $remaining = $order->total - $order->paid_amount;
        if ($amount > $remaining + 0.01) { // Adding small delta for float comparison
            throw ValidationException::withMessages(['amount' => "Payment amount ($amount) exceeds remaining balance (".number_format($remaining, 2).').']);
        }

        DB::transaction(function () use ($order, $amount) {
            $order->increment('paid_amount', $amount);
            $order->calculateTotals(); // This calls updatePaymentStatus internally
        });
    }

    public function cancelOrder(SalesOrder $order): void
    {
        if (in_array($order->status, [SalesOrder::STATUS_SHIPPED, SalesOrder::STATUS_DELIVERED])) {
            throw ValidationException::withMessages(['status' => 'Cannot cancel shipped or delivered orders. Use return instead.']);
        }

        $order->update(['status' => SalesOrder::STATUS_CANCELLED]);
    }

    public function deleteOrder(SalesOrder $order): void
    {
        if ($order->status !== SalesOrder::STATUS_DRAFT) {
            throw ValidationException::withMessages(['status' => 'Only draft orders can be deleted.']);
        }
        $order->delete();
    }
}
