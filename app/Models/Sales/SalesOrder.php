<?php

namespace App\Models\Sales;

use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrder extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SHIPPED = 'shipped';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_STATUS_UNPAID = 'unpaid';

    public const PAYMENT_STATUS_PARTIAL = 'partial';

    public const PAYMENT_STATUS_PAID = 'paid';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_CONFIRMED => 'Confirmed',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_SHIPPED => 'Shipped',
        self::STATUS_DELIVERED => 'Delivered',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    protected $fillable = [
        'order_number',
        'customer_id',
        'warehouse_id',
        'status',
        'order_date',
        'delivery_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'shipping_cost',
        'total',
        'paid_amount',
        'payment_status',
        'notes',
        'shipping_notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'delivery_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    // Relationships

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(SalesInvoice::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes

    public function scopeForCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeOfStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Methods

    public static function generateOrderNumber(): string
    {
        $prefix = 'SO';
        $date = now()->format('ymd');
        $count = static::whereDate('created_at', today())->count() + 1;

        return sprintf('%s-%s-%04d', $prefix, $date, $count);
    }

    public function calculateTotals(): void
    {
        $subtotal = $this->items->sum('total'); // Sum of item totals (which include item-level discounts and taxes if handled there)

        // Alternatively, if item total is just qty * price:
        // $subtotal = $this->items->sum(fn($item) => $item->quantity * $item->unit_price);

        // But SalesOrderItem usually has its own 'total' field calculated.
        // Let's assume SalesOrderItem 'total' IS the line total with tax/discount.
        // Wait, normally subtotal is sum of (qty * price), then order level tax/discount apply.
        // OR item level tax/discounts are summed up.

        // Let's rely on the service to coordinate, but usually model method helps recalculate from items.
        // Let's assume items store their own tax/discount amounts.

        $subtotal = $this->items->sum(fn ($item) => $item->quantity * $item->unit_price);
        $itemTax = $this->items->sum('tax_amount');
        $itemDiscount = $this->items->sum('discount_amount');

        // If we have order-level discount/shipping in $this attributes:

        $total = $subtotal + $itemTax - $itemDiscount + $this->shipping_cost - $this->discount_amount; // discount_amount on order level

        // Note: The schema has discount_amount on items AND order.
        // We'll treat order->discount_amount as ADDITIONAL discount.
        // And order->tax_amount as ADDITIONAL tax if needed, or just sum of item taxes.
        // Let's set order->tax_amount to sum of item taxes for now.

        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $itemTax,
            'total' => max(0, $subtotal + $itemTax - $itemDiscount + $this->shipping_cost - $this->discount_amount),
        ]);

        $this->updatePaymentStatus();
    }

    public function updatePaymentStatus(): void
    {
        if ($this->paid_amount >= $this->total) {
            $this->payment_status = self::PAYMENT_STATUS_PAID;
        } elseif ($this->paid_amount > 0) {
            $this->payment_status = self::PAYMENT_STATUS_PARTIAL;
        } else {
            $this->payment_status = self::PAYMENT_STATUS_UNPAID;
        }
        $this->saveQuietly();
    }
}
