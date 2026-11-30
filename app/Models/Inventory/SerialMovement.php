<?php

namespace App\Models\Inventory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SerialMovement extends Model
{
    use HasFactory;

    public const TYPE_STATUS_CHANGE = 'status_change';

    public const TYPE_WAREHOUSE_TRANSFER = 'warehouse_transfer';

    public const TYPE_SALE = 'sale';

    public const TYPE_RETURN = 'return';

    public const TYPE_ADJUSTMENT = 'adjustment';

    protected $fillable = [
        'serial_number_id',
        'from_status',
        'to_status',
        'movement_type',
        'reference_type',
        'reference_id',
        'from_warehouse_id',
        'to_warehouse_id',
        'notes',
        'created_by',
    ];

    // Relationships

    public function serialNumber(): BelongsTo
    {
        return $this->belongsTo(SerialNumber::class);
    }

    public function fromWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    // Scopes

    public function scopeForSerial($query, int $serialNumberId)
    {
        return $query->where('serial_number_id', $serialNumberId);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('movement_type', $type);
    }

    // Accessors

    public function getIsTransferAttribute(): bool
    {
        return $this->movement_type === self::TYPE_WAREHOUSE_TRANSFER;
    }

    public function getFromStatusLabelAttribute(): ?string
    {
        return $this->from_status ? (SerialNumber::STATUSES[$this->from_status] ?? $this->from_status) : null;
    }

    public function getToStatusLabelAttribute(): string
    {
        return SerialNumber::STATUSES[$this->to_status] ?? $this->to_status;
    }
}
