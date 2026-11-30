<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_transfer_id',
        'product_id',
        'batch_id',
        'quantity',
        'received_quantity',
    ];

    public function transfer()
    {
        return $this->belongsTo(StockTransfer::class, 'stock_transfer_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Inventory\Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(\App\Models\Inventory\Batch::class);
    }
}
