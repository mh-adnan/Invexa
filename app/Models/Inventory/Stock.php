<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'reserved_quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'reserved_quantity' => 'decimal:4',
            'available_quantity' => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity', '<=', 'products.min_stock_level')
            ->join('products', 'stocks.product_id', '=', 'products.id');
    }

    public function scopeReorderNeeded($query)
    {
        return $query->whereColumn('quantity', '<=', 'products.reorder_level')
            ->join('products', 'stocks.product_id', '=', 'products.id');
    }

    public function scopeInWarehouse($query, int $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public static function getStock(int $productId, int $warehouseId): ?self
    {
        return static::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();
    }

    public static function getOrCreateStock(int $productId, int $warehouseId): self
    {
        return static::firstOrCreate([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
        ], [
            'quantity' => 0,
            'reserved_quantity' => 0,
        ]);
    }
}
