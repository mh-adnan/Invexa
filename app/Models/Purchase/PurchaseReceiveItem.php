<?php

namespace App\Models\Purchase;

use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseReceiveItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_receive_id',
        'purchase_order_item_id',
        'product_id',
        'quantity',
        'unit_cost',
        'batch_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'unit_cost' => 'decimal:4',
        ];
    }

    // Relationships

    public function purchaseReceive(): BelongsTo
    {
        return $this->belongsTo(PurchaseReceive::class);
    }

    public function purchaseOrderItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    // Accessors

    public function getTotalCostAttribute(): float
    {
        return $this->quantity * $this->unit_cost;
    }
}
