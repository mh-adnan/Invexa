<?php

namespace App\Models\Sales;

use App\Models\Inventory\Warehouse;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesReturn extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_REJECTED = 'rejected';

    public const REFUND_STATUS_PENDING = 'pending';

    public const REFUND_STATUS_PROCESSED = 'processed';

    public const REFUND_STATUS_SKIPPED = 'skipped';

    protected $fillable = [
        'return_number',
        'sales_order_id',
        'warehouse_id',
        'return_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'refund_amount',
        'total',
        'status',
        'refund_status',
        'reason',
        'notes',
        'approved_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    // Relationships

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesReturnItem::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Methods

    public static function generateReturnNumber(): string
    {
        $prefix = 'SR';
        $date = now()->format('ymd');
        $count = static::whereDate('created_at', today())->count() + 1;

        return sprintf('%s-%s-%04d', $prefix, $date, $count);
    }

    public function calculateTotals(): void
    {
        $this->update([
            'total' => $this->items->sum('total'),
            // Basic logic, can be more complex if tax/discount are recalculated on return
        ]);
    }
}
