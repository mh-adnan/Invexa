<?php

namespace App\Models\Inventory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAdjustment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'adjustment_number',
        'product_id',
        'warehouse_id',
        'quantity',
        'adjustment_type',
        'reason',
        'notes',
        'created_by',
        'approved_by',
        'status',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'approved_at' => 'datetime',
        ];
    }

    public const TYPE_ADD = 'add';

    public const TYPE_REDUCE = 'reduce';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const REASONS = [
        'damage' => 'Damage',
        'loss' => 'Loss',
        'correction' => 'Stock Correction',
        'expired' => 'Expired',
        'other' => 'Other',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->adjustment_number)) {
                $model->adjustment_number = static::generateAdjustmentNumber();
            }
        });
    }

    public static function generateAdjustmentNumber(): string
    {
        $prefix = 'ADJ-';
        $date = now()->format('Ymd');
        $lastAdjustment = static::whereDate('created_at', today())
            ->orderByDesc('id')
            ->first();

        $sequence = $lastAdjustment ? ((int) substr($lastAdjustment->adjustment_number, -4) + 1) : 1;

        return $prefix.$date.str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function getIsAddAttribute(): bool
    {
        return $this->adjustment_type === self::TYPE_ADD;
    }

    public function getIsReduceAttribute(): bool
    {
        return $this->adjustment_type === self::TYPE_REDUCE;
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function getIsApprovedAttribute(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function getReasonLabelAttribute(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }
}
