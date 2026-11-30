<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SerialNumber extends Model
{
    use HasFactory;

    public const STATUS_IN_STOCK = 'in_stock';

    public const STATUS_RESERVED = 'reserved';

    public const STATUS_SOLD = 'sold';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_DAMAGED = 'damaged';

    public const STATUS_LOST = 'lost';

    public const STATUSES = [
        self::STATUS_IN_STOCK => 'In Stock',
        self::STATUS_RESERVED => 'Reserved',
        self::STATUS_SOLD => 'Sold',
        self::STATUS_RETURNED => 'Returned',
        self::STATUS_DAMAGED => 'Damaged',
        self::STATUS_LOST => 'Lost',
    ];

    protected $fillable = [
        'product_id',
        'batch_id',
        'warehouse_id',
        'serial_number',
        'status',
        'sold_to_customer_id',
        'reference_type',
        'reference_id',
        'notes',
    ];

    // Relationships

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(SerialMovement::class);
    }

    // Scopes

    public function scopeInStock($query)
    {
        return $query->where('status', self::STATUS_IN_STOCK);
    }

    public function scopeAvailable($query)
    {
        return $query->whereIn('status', [self::STATUS_IN_STOCK]);
    }

    public function scopeSold($query)
    {
        return $query->where('status', self::STATUS_SOLD);
    }

    public function scopeReserved($query)
    {
        return $query->where('status', self::STATUS_RESERVED);
    }

    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeInWarehouse($query, int $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeInBatch($query, int $batchId)
    {
        return $query->where('batch_id', $batchId);
    }

    // Accessors

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->status === self::STATUS_IN_STOCK;
    }

    // Methods

    public function updateStatus(string $newStatus, ?string $referenceType = null, ?int $referenceId = null, ?string $notes = null, ?int $userId = null): SerialMovement
    {
        $oldStatus = $this->status;

        $this->update([
            'status' => $newStatus,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);

        return $this->movements()->create([
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'movement_type' => 'status_change',
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'from_warehouse_id' => $this->warehouse_id,
            'to_warehouse_id' => $this->warehouse_id,
            'notes' => $notes,
            'created_by' => $userId ?? auth()->id(),
        ]);
    }
}
